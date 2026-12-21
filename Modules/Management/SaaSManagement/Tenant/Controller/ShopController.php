<?php

namespace Modules\Management\SaaSManagement\Tenant\Controller;

use App\Http\Controllers\Controller as BaseController;
use App\Jobs\ProvisionTenantContent;
use App\Support\CurrentPackage;
use App\Tenancy\Billing;
use App\Tenancy\ChangePlan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Modules\Management\DeliveryManagement\DeliveryArea\Database\Models\Model as DeliveryArea;
use Modules\Management\OrderManagement\Order\Database\Models\Model as Order;
use Modules\Management\ProductManagement\Product\Database\Models\Model as Product;
use Modules\Management\ProductManagement\ProductCategory\Database\Models\Model as Category;
use Modules\Management\SaaSManagement\Plan\Database\Models\Model as Plan;
use Modules\Management\SaaSManagement\Subscription\Database\Models\InvoiceModel as Invoice;
use Modules\Management\SettingManagement\WebsiteSettings\Database\Models\Model as SettingTitle;
use Modules\Management\UserManagement\User\Database\Models\Model as User;

/**
 * The merchant's own SaaS screens (shop domain, logged in):
 *   GET  /api/v1/saas/shop                       status banner data
 *   GET  /api/v1/saas/billing                    plan, usage, invoices, plans
 *   POST /api/v1/saas/billing/checkout           invoice for a plan + cycle
 *   POST /api/v1/saas/billing/invoices/{no}/pay  manual bKash/Nagad TrxID
 *   POST /api/v1/saas/billing/change-plan        upgrade, or schedule a downgrade
 *   POST /api/v1/saas/billing/keep-plan          undo a scheduled downgrade
 *   POST /api/v1/saas/billing/cancel | resume
 *   GET  /api/v1/saas/onboarding                 wizard state
 *   POST /api/v1/saas/onboarding/{step}          save one wizard step
 */
class ShopController extends BaseController
{
    /** Setup wizard steps per package: Basic sells one product, the others start with categories. */
    public const STEPS = [
        'basic'  => ['shop', 'product', 'delivery', 'contact', 'finish'],
        'medium' => ['shop', 'categories', 'delivery', 'contact', 'finish'],
        'pro'    => ['shop', 'categories', 'delivery', 'contact', 'finish'],
    ];

    public function shop()
    {
        $tenant = tenant()->load('plan');
        $sub    = Billing::currentSubscription();

        return entityResponse([
            'name'          => $tenant->name,
            'slug'          => $tenant->slug,
            'status'        => $tenant->status,
            'plan'          => $tenant->plan?->only(['name', 'slug', 'package']),
            'trial_ends_at' => $tenant->trial_ends_at,
            'period_end'    => $sub?->current_period_end,
            'cancel_at'     => $sub?->cancel_at,
            'days_left'     => $sub?->current_period_end ? (int) max(0, ceil(now()->diffInHours($sub->current_period_end, false) / 24)) : null,
            'open_invoice'  => $sub ? Billing::openInvoice($sub)?->only(['invoice_number', 'amount', 'due_date']) : null,
            'onboarding'    => [
                'completed' => (bool) ($tenant->meta['onboarding_completed'] ?? true),
                'step'      => $tenant->meta['onboarding_step'] ?? null,
            ],
            'shop_url'      => tenant_url($tenant, '/'),
        ]);
    }

    /* ───────────────────────────── Billing ───────────────────────────── */

    public function billing()
    {
        $tenant = tenant()->load('plan');
        $sub    = Billing::currentSubscription();

        return entityResponse([
            'status'       => $tenant->status,
            'subscription' => $sub?->load(['plan:id,name,slug,package,price_monthly,price_yearly', 'nextPlan:id,name,slug,package']),
            'limits'       => $tenant->plan?->limits ?? [],
            'usage'        => self::usage(),
            'invoices'     => Invoice::where('tenant_id', $tenant->id)->latest('id')->limit(24)
                ->get(['id', 'invoice_number', 'plan_id', 'kind', 'billing_cycle', 'amount', 'currency', 'status', 'due_date',
                    'period_start', 'period_end', 'paid_at', 'gateway', 'transaction_id', 'submitted_at', 'payment_submission'])
                ->load('plan:id,name'),
            'plans'        => Plan::active()->orderBy('sort_order')->get(['id', 'name', 'slug', 'package', 'price_monthly', 'price_yearly', 'limits']),
            'payment_info' => [
                // Where merchants send money (shown on the billing page). Set in .env.
                'bkash' => env('SAAS_BKASH_NUMBER'),
                'nagad' => env('SAAS_NAGAD_NUMBER'),
                'online' => app(\App\Payments\PaymentManager::class)->enabled(),
            ],
        ]);
    }

    public function checkout(Request $request)
    {
        $data = $request->validate([
            'plan'          => ['required', \Illuminate\Validation\Rule::exists('plans', 'slug')->where('is_active', true)],
            'billing_cycle' => 'required|in:monthly,yearly',
        ]);

        $sub = Billing::currentSubscription();
        if (!$sub) {
            return messageResponse('সাবস্ক্রিপশন পাওয়া যায়নি।', [], 404, 'error');
        }

        $plan = Plan::where('slug', $data['plan'])->firstOrFail();

        // A smaller plan must still fit what the shop already uses
        if ($problem = ChangePlan::problem($plan)) {
            return messageResponse($problem, ['code' => 'plan_too_small'], 422, 'error');
        }

        // In a paid period another plan is a plan change (prorated or scheduled), not a renewal
        if ($sub->status === 'active' && (int) $sub->plan_id !== (int) $plan->id && (int) $sub->next_plan_id !== (int) $plan->id) {
            return $this->planChange($sub, $plan);
        }

        $invoice = Billing::issueInvoice($sub, $plan, $data['billing_cycle']);

        return messageResponse('ইনভয়েস তৈরি হয়েছে', $invoice->only(['invoice_number', 'amount', 'currency', 'due_date', 'billing_cycle']), 201);
    }

    /** Upgrade now (after paying the difference) or move to a smaller plan when the period ends. */
    public function changePlan(Request $request)
    {
        $data = $request->validate([
            'plan' => ['required', \Illuminate\Validation\Rule::exists('plans', 'slug')->where('is_active', true)],
        ]);

        $sub  = Billing::currentSubscription();
        $plan = Plan::where('slug', $data['plan'])->firstOrFail();

        if (!$sub || in_array($sub->status, ['suspended', 'cancelled'], true)) {
            return messageResponse('আগে সাবস্ক্রিপশন চালু করুন।', ['code' => 'subscription_inactive'], 422, 'error');
        }
        if ((int) $sub->plan_id === (int) $plan->id) {
            return messageResponse('আপনি এখন এই প্ল্যানেই আছেন।', ['code' => 'same_plan'], 422, 'error');
        }
        if ($problem = ChangePlan::problem($plan)) {
            return messageResponse($problem, ['code' => 'plan_too_small'], 422, 'error');
        }

        return $this->planChange($sub, $plan);
    }

    public function keepPlan()
    {
        if ($sub = Billing::currentSubscription()) {
            ChangePlan::cancelScheduled($sub);
        }

        return messageResponse('এখনকার প্ল্যানই থাকছে।');
    }

    private function planChange($sub, Plan $plan)
    {
        $change = ChangePlan::request($sub, $plan);

        return match ($change['result']) {
            ChangePlan::NOW       => messageResponse("এখন থেকে আপনি {$plan->name} প্ল্যানে আছেন।", ['result' => 'now']),
            ChangePlan::PAY       => messageResponse("পেমেন্ট হলেই {$plan->name} প্ল্যান চালু হবে।", ['result' => 'pay']
                + $change['invoice']->only(['invoice_number', 'amount', 'currency', 'due_date', 'billing_cycle']), 201),
            ChangePlan::SCHEDULED => messageResponse("{$change['at']->format('d/m/Y')} তারিখে {$plan->name} প্ল্যান চালু হবে। ততদিন এখনকার প্ল্যানই থাকবে।", ['result' => 'scheduled', 'at' => $change['at']]),
        };
    }

    public function submitPayment(Request $request, string $number)
    {
        $data = $request->validate([
            'method'         => 'required|in:bkash,nagad,rocket,bank',
            'transaction_id' => 'required|string|max:100',
            'sender_number'  => 'nullable|string|max:30',
        ]);

        $invoice = Invoice::where('tenant_id', tenancy()->id())->where('invoice_number', $number)->first();
        if (!$invoice || $invoice->status !== 'unpaid') {
            return messageResponse('এই ইনভয়েসে পেমেন্ট দেওয়া যাবে না।', [], 404, 'error');
        }

        if (Invoice::where('transaction_id', $data['transaction_id'])->exists()
            || Invoice::where('payment_submission->transaction_id', $data['transaction_id'])->where('id', '!=', $invoice->id)->exists()) {
            return messageResponse('এই Transaction ID আগে ব্যবহার হয়েছে।', [], 422, 'error');
        }

        Billing::submitManualPayment($invoice, $data);

        return messageResponse('পেমেন্টের তথ্য জমা হয়েছে। যাচাই শেষে সাবস্ক্রিপশন চালু হবে।', $invoice->fresh()->only(['invoice_number', 'submitted_at']));
    }

    public function cancel()
    {
        $sub = Billing::currentSubscription();
        if (!$sub || in_array($sub->status, ['cancelled'], true)) {
            return messageResponse('বাতিল করার মতো সাবস্ক্রিপশন নেই।', [], 422, 'error');
        }

        $sub->update(['cancel_at' => $sub->current_period_end && $sub->current_period_end->isFuture() ? $sub->current_period_end : now()]);

        return messageResponse('মেয়াদ শেষে সাবস্ক্রিপশন বাতিল হবে।', ['cancel_at' => $sub->cancel_at]);
    }

    public function resume()
    {
        $sub = Billing::currentSubscription();
        $sub?->update(['cancel_at' => null]);

        return messageResponse('বাতিলের অনুরোধ তুলে নেওয়া হয়েছে।');
    }

    /** Download all of the shop's data as JSON (also allowed when suspended / cancelled). */
    public function export()
    {
        $tenant = tenant();
        $path   = \App\Tenancy\TenantData::export($tenant->id, storage_path('app/exports/' . $tenant->slug . '-' . now()->format('Ymd-His') . '-' . \Illuminate\Support\Str::random(6) . '.json'));

        return response()->download($path, $tenant->slug . '-export-' . now()->format('Y-m-d') . '.json', ['Content-Type' => 'application/json'])->deleteFileAfterSend();
    }

    /** What the shop currently uses, for the billing page and limit checks. */
    public static function usage(): array
    {
        $dir = public_path('uploads/tenants/' . tenancy()->id());

        return [
            'products'             => Product::count(),
            'orders_this_month'    => Order::where('created_at', '>=', now()->startOfMonth())->count(),
            'staff'                => User::count(),
            'storage_mb'           => File::isDirectory($dir)
                ? round(collect(File::allFiles($dir))->sum(fn ($f) => $f->getSize()) / 1048576, 1)
                : 0,
        ];
    }

    /* ──────────────────────────── Onboarding ─────────────────────────── */

    public function onboarding()
    {
        $tenant  = tenant();
        $product = Product::orderBy('id')->first();

        return entityResponse([
            'step'      => $tenant->meta['onboarding_step'] ?? 'shop',
            'completed' => (bool) ($tenant->meta['onboarding_completed'] ?? false),
            'steps'     => self::steps(),
            'values'    => [
                'site_name'       => self::setting('site_name') ?? $tenant->name,
                'logo'            => self::setting('image'),
                'phone_number'    => self::setting('phone_number'),
                'whatsapp_number' => self::setting('whatsapp_number'),
                'messenger_url'   => self::setting('messenger_url'),
                'address'         => self::setting('address'),
                'product'         => $product?->only(['id', 'name', 'description', 'regular_price', 'sales_price', 'image']),
                'categories'      => Category::where('status', 'active')->orderBy('display_order')->orderBy('id')->get(['id', 'category_name', 'parent_category_id']),
                'delivery_areas'  => DeliveryArea::where('status', 'active')->get(['id', 'area_name', 'delivery_charge']),
            ],
            'shop_url'  => tenant_url($tenant, '/'),
        ]);
    }

    public function saveStep(Request $request, string $step)
    {
        $steps = self::steps();
        if (!in_array($step, $steps, true)) {
            abort(404);
        }

        $rules = [
            'shop'     => ['site_name' => 'required|string|max:150', 'phone_number' => 'nullable|string|max:30', 'logo' => 'nullable|image|max:2048'],
            'product'  => ['name' => 'required|string|max:255', 'regular_price' => 'required|numeric|min:0',
                           'sales_price' => 'nullable|numeric|min:0|lte:regular_price', 'description' => 'nullable|string', 'image' => 'nullable|image|max:4096'],
            'categories' => ['categories' => 'required|array|min:1|max:50', 'categories.*.id' => 'nullable|integer',
                             'categories.*.category_name' => 'required|string|max:255'],
            'delivery' => ['areas' => 'required|array|min:1|max:20', 'areas.*.area_name' => 'required|string|max:100',
                           'areas.*.delivery_charge' => 'required|numeric|min:0'],
            'contact'  => ['whatsapp_number' => 'nullable|string|max:30', 'messenger_url' => 'nullable|url|max:255', 'address' => 'nullable|string|max:255'],
            'finish'   => [],
        ][$step];

        $data = $request->validate($rules);

        DB::transaction(function () use ($request, $step, $steps, $data) {
            match ($step) {
                'shop'     => self::saveShop($request, $data),
                'product'  => self::saveProduct($request, $data),
                'categories' => self::saveCategories($data['categories']),
                'delivery' => self::saveDelivery($data),
                'contact'  => collect($data)->each(fn ($v, $k) => ProvisionTenantContent::setSetting($k, $v)),
                'finish'   => null,
            };

            $tenant = tenant();
            $next   = $steps[array_search($step, $steps, true) + 1] ?? 'finish';
            $tenant->update(['meta' => array_merge($tenant->meta ?? [], [
                'onboarding_step'      => $next,
                'onboarding_completed' => $step === 'finish' || ($tenant->meta['onboarding_completed'] ?? false),
            ])]);
        });

        return messageResponse('সংরক্ষণ হয়েছে', ['next' => tenant()->meta['onboarding_step'], 'completed' => tenant()->meta['onboarding_completed']]);
    }

    private static function saveShop(Request $request, array $data): void
    {
        ProvisionTenantContent::setSetting('site_name', $data['site_name']);
        ProvisionTenantContent::setSetting('meta_title', $data['site_name']);
        if (!empty($data['phone_number'])) {
            ProvisionTenantContent::setSetting('phone_number', $data['phone_number']);
        }
        if ($request->hasFile('logo')) {
            ProvisionTenantContent::setSetting('image', uploader($request->file('logo'), 'uploads/settings'));
        }
        tenant()->update(['name' => $data['site_name']]);
    }

    private static function saveProduct(Request $request, array $data): void
    {
        $values = collect($data)->only(['name', 'regular_price', 'sales_price', 'description'])->all();
        if ($request->hasFile('image')) {
            $values['image'] = [uploader($request->file('image'), 'uploads/product')];
        }

        $product = Product::orderBy('id')->first();
        $product ? $product->update($values) : Product::create($values + ['status' => 'active']);
    }

    /** Rename, add, or switch off categories. Nothing is deleted: products may still point to them. */
    private static function saveCategories(array $rows): void
    {
        $keep = [];
        foreach ($rows as $i => $row) {
            $values   = ['category_name' => $row['category_name'], 'display_order' => $i + 1, 'status' => 'active'];
            $category = !empty($row['id']) ? Category::find($row['id']) : null;
            $category ? $category->update($values) : $category = Category::create($values);
            $keep[] = $category->id;
        }

        Category::whereNotIn('id', $keep)->update(['status' => 'inactive']);
    }

    private static function saveDelivery(array $data): void
    {
        DeliveryArea::query()->get()->each->delete();          // soft delete old areas (scoped to this shop)

        foreach ($data['areas'] as $i => $area) {
            DeliveryArea::create([
                'area_name'       => $area['area_name'],
                'delivery_charge' => $area['delivery_charge'],
                'is_available'    => 'yes',
                'cod_available'   => 'yes',
                'status'          => 'active',
            ]);
        }
    }

    /** @return string[] */
    private static function steps(): array
    {
        return self::STEPS[CurrentPackage::key()] ?? self::STEPS['basic'];
    }

    private static function setting(string $key): ?string
    {
        return SettingTitle::where('title', $key)->first()?->setting_values()->value('value');
    }

}
