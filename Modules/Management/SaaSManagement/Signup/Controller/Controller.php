<?php

namespace Modules\Management\SaaSManagement\Signup\Controller;

use App\Http\Controllers\Controller as BaseController;
use App\Tenancy\MagicLink;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Modules\Mail\OTPSendMail;
use Modules\Management\SaaSManagement\Plan\Database\Models\Model as Plan;
use Modules\Management\SaaSManagement\Tenant\Actions\RegisterTenant;

/**
 * Self-service signup on the central domain:
 *   plans → check slug → e-mail OTP → register (shop is provisioned) → magic login
 */
class Controller extends BaseController
{
    public const OTP_MINUTES = 15;

    /** GET /signup — Inertia page */
    public function page()
    {
        return Inertia::render('Saas/Signup', [
            'plans'      => self::publicPlans(),
            'baseDomain' => config('tenancy.base_domain'),
        ]);
    }

    /** GET /api/saas/plans */
    public function plans()
    {
        return entityResponse(self::publicPlans());
    }

    /** GET /api/saas/check-slug?slug= */
    public function checkSlug(Request $request)
    {
        $slug    = strtolower(trim((string) $request->query('slug')));
        $problem = RegisterTenant::slugProblem($slug);

        return entityResponse([
            'slug'      => $slug,
            'available' => $problem === null,
            'message'   => $problem ?? 'নামটি পাওয়া যাচ্ছে ✓',
            'url'       => $slug . '.' . config('tenancy.base_domain'),
        ]);
    }

    /** POST /api/saas/signup/send-otp {email} */
    public function sendOtp(Request $request)
    {
        $data = $request->validate(['email' => 'required|email|max:150']);
        $otp  = (string) random_int(100000, 999999);

        DB::table('otp_codes')->whereNull('tenant_id')->where('email', $data['email'])->delete();
        DB::table('otp_codes')->insert([
            'tenant_id'     => null,                       // central signup OTP
            'email'         => $data['email'],
            'otp'           => $otp,
            'type'          => null,
            'validate_till' => now()->addMinutes(self::OTP_MINUTES),
            'created_at'    => now(),
            'updated_at'    => now(),
        ]);

        try {
            Mail::to($data['email'])->send(new OTPSendMail($otp));
        } catch (\Throwable $e) {
            report($e);
            if (!app()->isLocal()) {
                return messageResponse('ইমেইল পাঠানো যায়নি। কিছুক্ষণ পরে আবার চেষ্টা করুন।', [], 503, 'error');
            }
        }

        // Local development has no real mailbox: show the code
        return messageResponse('আপনার ইমেইলে ৬ অঙ্কের কোড পাঠানো হয়েছে।', app()->isLocal() ? ['otp' => $otp] : []);
    }

    /** POST /api/saas/signup */
    public function register(Request $request)
    {
        $data = $request->validate([
            'shop_name'     => 'required|string|max:150',
            'slug'          => ['required', 'string', function ($attr, $value, $fail) {
                if ($problem = RegisterTenant::slugProblem($value)) {
                    $fail($problem);
                }
            }],
            'owner_name'    => 'required|string|max:30',
            'email'         => 'required|email|max:50',        // users.email is varchar(50)
            'phone'         => 'required|string|max:20',
            'password'      => 'required|string|min:8|confirmed',
            'plan'          => ['required', Rule::exists('plans', 'slug')->where('is_active', true)],
            'billing_cycle' => 'nullable|in:monthly,yearly',
            'otp'           => 'required|digits:6',
            'accept_terms'  => 'accepted',
        ]);

        $otpRow = DB::table('otp_codes')
            ->whereNull('tenant_id')
            ->where('email', $data['email'])
            ->where('otp', $data['otp'])
            ->where('validate_till', '>=', now())
            ->first();

        if (!$otpRow) {
            return response()->json(['status' => 'error', 'message' => 'কোডটি ভুল বা মেয়াদোত্তীর্ণ।', 'errors' => ['otp' => ['কোডটি ভুল বা মেয়াদোত্তীর্ণ।']]], 422);
        }

        ['tenant' => $tenant, 'owner' => $owner] = RegisterTenant::execute($data);

        DB::table('otp_codes')->where('id', $otpRow->id)->delete();

        return messageResponse('শপ তৈরি হয়েছে!', [
            'slug'     => $tenant->slug,
            'shop_url' => tenant_url($tenant, '/'),
            'redirect' => MagicLink::url($tenant, $owner->id, '/admin#/onboarding'),
        ], 201);
    }

    private static function publicPlans()
    {
        return Plan::active()->orderBy('sort_order')
            ->get(['id', 'name', 'slug', 'package', 'price_monthly', 'price_yearly', 'trial_days', 'limits']);
    }
}
