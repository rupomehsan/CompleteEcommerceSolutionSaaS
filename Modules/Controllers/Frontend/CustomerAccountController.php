<?php

namespace Modules\Controllers\Frontend;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\Rules\Password;
use App\Models\CustomerAccount as Account;
use Modules\Management\CustomerManagement\Wishlist\Database\Models\Model as Wishlist;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;
use Modules\Management\DeliveryManagement\DeliveryArea\Database\Models\Model as DeliveryArea;
use Modules\Management\OrderManagement\Order\Database\Models\Model as Order;

/**
 * Storefront customer accounts (Professional): sign up / in, "My account", order history and tracking.
 * Guests can still order without an account and follow the order with its number + phone on /track.
 */
class CustomerAccountController extends BusinessController
{
    /** Where the buyer is in the delivery, in order; cancelled / returned are handled apart */
    private const STEPS = ['pending', 'confirmed', 'processing', 'shipped', 'delivered'];

    private function me(): ?Account
    {
        return Auth::guard('customer')->user();
    }

    /** Only a path of this shop: never send the buyer to another site after login */
    private function next(Request $request): string
    {
        $next = (string) $request->input('next', '');

        return preg_match('#^/(?!/)[A-Za-z0-9/_\-?=&%.]*$#', $next) ? $next : '/account';
    }

    /* ───────────────────────────── sign up / in / out ───────────────────────────── */

    public function loginPage(Request $request)
    {
        return $this->me() ? redirect('/account') : $this->page('AccountLogin', ['next' => $this->next($request)]);
    }

    public function registerPage(Request $request)
    {
        return $this->me() ? redirect('/account') : $this->page('AccountRegister', ['next' => $this->next($request)]);
    }

    public function login(Request $request)
    {
        $data = $request->validate(['login' => 'required|string|max:150', 'password' => 'required|string|max:200']);

        $key = 'customer-login:' . mb_strtolower($data['login']) . '|' . $request->ip();
        if (RateLimiter::tooManyAttempts($key, 6)) {
            return back()->withErrors(['login' => __('অনেকবার ভুল হয়েছে। কিছুক্ষণ পর আবার চেষ্টা করুন।')]);
        }

        $account = Account::findByLogin($data['login']);
        if (!$account || $account->status !== 'active' || !Hash::check($data['password'], $account->password)) {
            RateLimiter::hit($key, 300);

            return back()->withErrors(['login' => __('মোবাইল নম্বর/ইমেইল বা পাসওয়ার্ড ঠিক নয়।')]);
        }

        RateLimiter::clear($key);
        $this->signIn($request, $account, $request->boolean('remember'));

        return redirect($this->next($request));
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name'     => 'required|string|min:2|max:120',
            'phone'    => 'required|string|max:20',
            'email'    => 'nullable|email|max:150',
            'password' => ['required', 'string', Password::min(6)->max(100)],
        ]);

        $phone = Account::normalizePhone($data['phone']);
        if (!$phone) {
            return back()->withErrors(['phone' => __('সঠিক মোবাইল নম্বর দিন, যেমন 01712345678।')])->withInput();
        }
        if (Account::phoneTaken($phone)) {
            return back()->withErrors(['phone' => __('এই নম্বরে আগে থেকেই একটি অ্যাকাউন্ট আছে। লগইন করুন।')])->withInput();
        }
        if (Account::emailTaken($data['email'] ?? null)) {
            return back()->withErrors(['email' => __('এই ইমেইলে আগে থেকেই একটি অ্যাকাউন্ট আছে।')])->withInput();
        }

        $this->signIn($request, Account::register(['phone' => $phone] + $data), true);

        return redirect($this->next($request));
    }

    public function signIn(Request $request, Account $account, bool $remember = false): void
    {
        Auth::guard('customer')->login($account, $remember);
        if ($request->hasSession()) {
            $request->session()->regenerate();
        }
        $account->forceFill(['last_login_at' => now()])->saveQuietly();
    }

    public function logout(Request $request)
    {
        Auth::guard('customer')->logout();
        $request->session()->regenerateToken();

        return redirect('/');
    }

    /* ───────────────────────────── my account ───────────────────────────── */

    public function dashboard()
    {
        $me = $this->me();
        $orders = Order::query()->where('customer_account_id', $me->id);

        return $this->page('Account', [
            'stats'  => [
                'orders'    => (clone $orders)->count(),
                'open'      => (clone $orders)->whereIn('order_status', ['pending', 'confirmed', 'processing', 'shipped'])->count(),
                'delivered' => (clone $orders)->where('order_status', 'delivered')->count(),
                'spent'     => (float) (clone $orders)->whereNotIn('order_status', ['cancelled', 'returned'])->sum('total_amount'),
            ],
            'recent' => (clone $orders)->latest('id')->limit(3)->get()->map(fn ($o) => $this->summary($o))->values(),
        ]);
    }

    public function orders(Request $request)
    {
        $paginator = Order::query()->where('customer_account_id', $this->me()->id)->latest('id')->paginate(8)->withQueryString();

        return $this->page('AccountOrders', ['orders' => $paginator->through(fn ($o) => $this->summary($o))]);
    }

    public function order(string $number)
    {
        $order = Order::query()->where('customer_account_id', $this->me()->id)->where('order_number', $number)->firstOrFail();

        return $this->page('AccountOrder', ['order' => $this->detail($order), 'own' => true]);
    }

    public function cancel(string $number)
    {
        $order = Order::query()->where('customer_account_id', $this->me()->id)->where('order_number', $number)->firstOrFail();

        if ($order->order_status !== 'pending') {
            return back()->withErrors(['cancel' => __('এই অর্ডারটি আর বাতিল করা যাবে না। আমাদের সাথে যোগাযোগ করুন।')]);
        }
        Order::$actor = 'customer';
        try {
            $order->update(['order_status' => 'cancelled']);
        } finally {
            Order::$actor = '';
        }

        return back();
    }

    public function profilePage()
    {
        return $this->page('AccountProfile', ['places' => DeliveryArea::places(), 'saved' => $this->me()->profile?->only('division', 'district', 'thana', 'address')]);
    }

    public function profile(Request $request)
    {
        $me = $this->me();
        $data = $request->validate([
            'name'     => 'required|string|min:2|max:120',
            'email'    => 'nullable|email|max:150',
            'division' => 'nullable|string|max:100',
            'district' => 'nullable|string|max:100',
            'thana'    => 'nullable|string|max:100',
            'address'  => 'nullable|string|max:500',
        ]);
        if (Account::emailTaken($data['email'] ?? null, $me->id)) {
            return back()->withErrors(['email' => __('এই ইমেইলে আগে থেকেই একটি অ্যাকাউন্ট আছে।')]);
        }
        $me->saveProfile($data);

        return back()->with('saved', 'profile');
    }

    public function password(Request $request)
    {
        $me = $this->me();
        $data = $request->validate([
            'current_password' => 'required|string',
            'password'         => ['required', 'string', Password::min(6)->max(100)],
        ]);
        if (!Hash::check($data['current_password'], $me->password)) {
            return back()->withErrors(['current_password' => __('বর্তমান পাসওয়ার্ড ঠিক নয়।')]);
        }
        $me->update(['password' => $data['password']]);

        return back()->with('saved', 'password');
    }

    /* ───────────────────────────── track an order (guests too) ───────────────────────────── */

    /** The order number is the key (a long random code on the customer's receipt); the page shows no phone or street address. */
    public function track(Request $request)
    {
        $found = null;
        $searched = $request->filled('order');

        if ($searched) {
            $request->validate(['order' => 'required|string|max:50']);
            $order = Order::query()->where('order_number', strtoupper(trim($request->input('order'))))->first();
            $found = $order ? $this->detail($order, true) : null;
        }

        return $this->page('Track', ['order' => $found, 'searched' => $searched, 'query' => $request->only('order')]);
    }

    /* ───────────────────────────── forgot / reset password ───────────────────────────── */

    public function forgotPage()
    {
        return $this->me() ? redirect('/account') : $this->page('AccountForgot', ['sent' => session('sent', false)]);
    }

    /** Always answers the same, so it cannot be used to find out who has an account. The link goes to the account's e-mail. */
    public function forgot(Request $request)
    {
        $data = $request->validate(['login' => 'required|string|max:150']);
        $account = Account::findByLogin($data['login']);

        if ($account && $account->status === 'active' && $account->email) {
            // single use: the link carries a fingerprint of the current password, which changes once it is used
            $link = URL::temporarySignedRoute('shop.account.reset', now()->addMinutes(60), ['id' => $account->id, 'h' => $this->fingerprint($account)]);
            $this->mail($account->email, __('পাসওয়ার্ড রিসেট'), '<p>' . e(__('আপনার পাসওয়ার্ড বদলাতে নিচের লিংকে যান (৬০ মিনিট পর্যন্ত চলবে):')) . '</p><p><a href="' . e($link) . '">' . e($link) . '</a></p><p>' . e(__('আপনি অনুরোধ না করে থাকলে এই ইমেইল উপেক্ষা করুন।')) . '</p>');
        }

        return back()->with('sent', true);
    }

    public function resetPage(Request $request, int $id)
    {
        $account = Account::find($id);
        if (!$account || !hash_equals($this->fingerprint($account), (string) $request->query('h'))) {
            return $this->page('AccountReset', ['valid' => false]);
        }

        return $this->page('AccountReset', ['valid' => true]);
    }

    public function reset(Request $request, int $id)
    {
        $data = $request->validate(['password' => ['required', 'string', Password::min(6)->max(100)]]);
        $account = Account::find($id);
        if (!$account || !hash_equals($this->fingerprint($account), (string) $request->query('h'))) {
            return back()->withErrors(['password' => __('এই লিংকটি আর কাজ করবে না। আবার পাসওয়ার্ড রিসেটের অনুরোধ করুন।')]);
        }
        $account->update(['password' => $data['password']]);
        $this->signIn($request, $account, false);

        return redirect('/account');
    }

    private function fingerprint(Account $account): string
    {
        return substr(hash_hmac('sha256', $account->password . '|' . $account->id, (string) config('app.key')), 0, 20);
    }

    /** Sent with the shop's own mail settings (Site Settings), like the order e-mail to the owner */
    private function mail(string $to, string $subject, string $html): void
    {
        try {
            if ($host = get_website_setting('mail_host')) {
                $user = get_website_setting('mail_username');
                config([
                    'mail.mailers.smtp.host'       => $host,
                    'mail.mailers.smtp.port'       => get_website_setting('mail_port'),
                    'mail.mailers.smtp.username'   => $user,
                    'mail.mailers.smtp.password'   => get_website_setting('mail_password'),
                    'mail.mailers.smtp.encryption' => get_website_setting('mail_encryption'),
                    'mail.from.address'            => $user,
                    'mail.from.name'               => get_website_setting('site_name', config('mail.from.name')),
                ]);
            }
            Mail::html($html, fn ($m) => $m->to($to)->subject($subject));
        } catch (\Throwable $e) {
            Log::error('Customer mail failed: ' . $e->getMessage());
        }
    }

    /* ───────────────────────────── wishlist, quick view ───────────────────────────── */

    public function wishlistPage()
    {
        return $this->page('Wishlist', []);
    }

    /** Cards for the product ids the browser keeps (a guest's list) or the server keeps (a customer's), in the order given */
    public function wishlistItems(Request $request)
    {
        $ids = collect(explode(',', (string) $request->query('ids')))->map(fn ($i) => (int) $i)->filter()->unique()->take(60)->values();
        $cards = $this->cards($this->products()->whereIn('id', $ids))->keyBy('id');

        return response()->json(['items' => $ids->map(fn ($id) => $cards->get($id))->filter()->values()]);
    }

    /** Merge the guest's list into the customer's and answer with the full list */
    public function wishlistSync(Request $request)
    {
        $me = $this->me();
        $ids = collect((array) $request->input('ids'))->map(fn ($i) => (int) $i)->filter()->unique()->take(200);
        $valid = $this->products()->whereIn('id', $ids)->pluck('id');
        foreach ($valid as $id) {
            Wishlist::firstOrCreate(['user_id' => $me->id, 'product_id' => $id]);
        }

        return response()->json(['ids' => $this->wishlistIds($me)]);
    }

    public function wishlistToggle(Request $request)
    {
        $me = $this->me();
        $data = $request->validate(['product_id' => 'required|integer', 'on' => 'required|boolean']);
        if ($data['on'] && $this->products()->whereKey($data['product_id'])->exists()) {
            Wishlist::firstOrCreate(['user_id' => $me->id, 'product_id' => $data['product_id']]);
        } else {
            Wishlist::where('user_id', $me->id)->where('product_id', $data['product_id'])->delete();
        }

        return response()->json(['ids' => $this->wishlistIds($me)]);
    }

    private function wishlistIds(Account $me): array
    {
        // only products that are still on sale
        return Wishlist::where('user_id', $me->id)->whereIn('product_id', $this->products()->select('id'))->latest('id')->pluck('product_id')->map(fn ($i) => (int) $i)->all();
    }

    /** Everything the quick-view window needs: images, short text and the options to choose */
    public function quick(string $slug)
    {
        $product = $this->products()->with(['category', 'attributeOptions.attribute'])->withCount('attributeOptions')->where('slug', $slug)->firstOrFail();

        return response()->json($this->decorate(collect([$product]))->first() + [
            'images'     => array_slice($product->images(), 0, 5),
            'attributes' => $product->attributeOptions->filter(fn ($o) => $o->attribute)->groupBy(fn ($o) => $o->attribute->name)
                ->map(fn ($options, $name) => ['name' => $name, 'options' => $options->map(fn ($o) => ['value' => $o->option_value, 'color' => $o->color_code])->values()])->values(),
        ]);
    }

    /* ───────────────────────────── shapes ───────────────────────────── */

    private function summary(Order $order): array
    {
        $first = $order->order_items()->with('product')->first();

        return [
            'number'  => $order->order_number,
            'date'    => $order->created_at?->toIso8601String(),
            'status'  => $order->order_status,
            'total'   => (float) $order->total_amount,
            'items'   => (int) $order->order_items()->sum('quantity'),
            'name'    => $first?->product_name,
            'image'   => ($first?->product?->images()[0] ?? null),
        ];
    }

    private function detail(Order $order, bool $public = false): array
    {
        $items = $order->order_items()->with('product')->get()->map(fn ($i) => [
            'name'     => $i->product_name,
            'slug'     => $i->product?->slug,
            'image'    => $i->product?->images()[0] ?? null,
            'qty'      => (int) $i->quantity,
            'price'    => (float) $i->unit_price,
            'total'    => (float) $i->total_price,
            'options'  => $i->selected_attributes ?: null,
        ])->values();

        return $this->summary($order) + [
            'items_list' => $items,
            'subtotal'   => (float) $order->subtotal,
            'shipping'   => (float) $order->shipping_charge,
            'discount'   => (float) $order->discount_amount,
            'payment'    => $order->payment_method,
            'paid'       => $order->payment_status,
            // the public tracking page shows the area only: no phone, no street address, no note
            'name_to'    => $public ? mb_strstr($order->customer_name, ' ', true) ?: $order->customer_name : $order->customer_name,
            'phone'      => $public ? null : $order->customer_phone,
            'place'      => collect([$order->delivery_thana, $order->delivery_district, $order->delivery_division])->filter()->implode(', '),
            'address'    => $public ? null : $order->delivery_address,
            'note'       => $public ? null : $order->special_notes,
            'can_cancel' => !$public && $order->order_status === 'pending' && $order->customer_account_id !== null,
            'timeline'   => $this->timeline($order),
        ];
    }

    /** placed → confirmed → processing → shipped → delivered, with the time each was reached; or placed → cancelled / returned */
    private function timeline(Order $order): array
    {
        $at = $order->logs()->where('activity_type', 'status_change')->oldest('id')->get()
            ->groupBy('new_status')->map(fn ($rows) => $rows->first()->created_at?->toIso8601String());

        $status = $order->order_status ?: 'pending';
        $steps = [['key' => 'pending', 'at' => $order->created_at?->toIso8601String(), 'done' => true]];

        if (in_array($status, ['cancelled', 'returned'], true)) {
            return array_merge($steps, [['key' => $status, 'at' => $at[$status] ?? null, 'done' => true, 'bad' => true]]);
        }

        $reached = array_search($status, self::STEPS, true);
        foreach (array_slice(self::STEPS, 1) as $i => $key) {
            $steps[] = ['key' => $key, 'at' => $at[$key] ?? null, 'done' => $reached !== false && ($i + 1) <= $reached];
        }

        return $steps;
    }
}
