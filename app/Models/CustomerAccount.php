<?php

namespace App\Models;

use App\Support\CustomerRole;
use Illuminate\Support\Facades\DB;
use Modules\Management\CustomerManagement\Customer\Database\Models\Model as Customer;
use Modules\Management\OrderManagement\Order\Database\Models\Model as Order;
use Modules\Management\UserManagement\User\Database\Models\Model as User;

/**
 * A shopper on one shop's storefront (guard "customer"): a row of `users` with the Customer role, plus a CRM profile
 * in `customers` (user_id) that keeps the saved delivery place and the order totals the admin sees.
 * Never an admin: App\Scopes\ExcludeCustomers keeps these rows away from the admin `users` model.
 */
class CustomerAccount extends User
{
    protected $casts = ['password' => 'hashed', 'last_login_at' => 'datetime'];
    protected $hidden = ['password', 'remember_token'];

    protected static function booted()
    {
        parent::booted();

        // only customers (the admin scope that hides them is switched off for this class)
        static::addGlobalScope('customers-only', fn ($q) => $q->whereIn($q->getModel()->qualifyColumn('role_id'), CustomerRole::ids()));
        static::creating(fn (self $account) => $account->role_id ??= CustomerRole::id());
    }

    /** 01712-345678, +8801712345678, 8801712345678 -> 01712345678; null when it is not a Bangladeshi mobile number */
    public static function normalizePhone(?string $phone): ?string
    {
        $digits = preg_replace('/\D+/', '', (string) $phone);
        $digits = preg_replace('/^(?:00)?88/', '', $digits);

        return preg_match('/^01[3-9]\d{8}$/', $digits) ? $digits : null;
    }

    /** The account for a login name: a phone number or an e-mail address */
    public static function findByLogin(string $login): ?self
    {
        $login = trim($login);
        if (str_contains($login, '@')) {
            return static::query()->where('email', mb_strtolower($login))->first();
        }
        $phone = static::normalizePhone($login);

        return $phone ? static::query()->where('phone', $phone)->first() : null;
    }

    /** Is this e-mail taken by anybody in the shop (a customer or a staff user)? */
    public static function emailTaken(?string $email, ?int $exceptId = null): bool
    {
        $email = mb_strtolower(trim((string) $email));

        return $email !== '' && User::withoutGlobalScopes()->where('tenant_id', tenancy()->id())->where('email', $email)
            ->when($exceptId, fn ($q) => $q->whereKeyNot($exceptId))->exists();
    }

    public static function phoneTaken(string $phone): bool
    {
        return User::withoutGlobalScopes()->where('tenant_id', tenancy()->id())->where('phone', $phone)->exists();
    }

    /** User + CRM profile in one go. $data: name, phone (already normalised), email?, password, division?, district?, thana?, address? */
    public static function register(array $data): self
    {
        return DB::transaction(function () use ($data) {
            $account = static::create([
                'name'     => trim($data['name']),
                'phone'    => $data['phone'],
                'email'    => $data['email'] ?? null,
                'password' => $data['password'],
                'status'   => 'active',
            ]);
            Customer::create([
                'user_id'      => $account->id,
                'name'         => $account->name,
                'email'        => $account->email,
                'phone_number' => $account->phone,
                'division'     => $data['division'] ?? null,
                'district'     => $data['district'] ?? null,
                'thana'        => $data['thana'] ?? null,
                'address'      => $data['address'] ?? null,
                'total_orders' => 0,
                'total_spent'  => 0,
                'status'       => 'active',
            ]);

            return $account;
        });
    }

    public function setEmailAttribute($value): void
    {
        $value = trim((string) $value);
        $this->attributes['email'] = $value === '' ? null : mb_strtolower($value);
    }

    public function profile()
    {
        return $this->hasOne(Customer::class, 'user_id');
    }

    public function orders()
    {
        return $this->hasMany(Order::class, 'customer_account_id');
    }

    /** Save the name / e-mail / delivery place on both the user and the CRM profile */
    public function saveProfile(array $data): void
    {
        $this->update(['name' => $data['name'], 'email' => $data['email'] ?? null]);
        Customer::updateOrCreate(['user_id' => $this->id], [
            'name'         => $this->name,
            'email'        => $this->email,
            'phone_number' => $this->phone,
            'division'     => $data['division'] ?? null,
            'district'     => $data['district'] ?? null,
            'thana'        => $data['thana'] ?? null,
            'address'      => $data['address'] ?? null,
            'status'       => 'active',
        ]);
    }

    /** Order count / spent / last order date for the admin Customers list (cancelled and returned orders do not count) */
    public function refreshTotals(): void
    {
        $orders = $this->orders()->whereNotIn('order_status', ['cancelled', 'returned']);
        Customer::where('user_id', $this->id)->update([
            'total_orders'    => (clone $orders)->count(),
            'total_spent'     => (clone $orders)->sum('total_amount'),
            'last_order_date' => (clone $orders)->max('created_at') ? date('Y-m-d', strtotime((clone $orders)->max('created_at'))) : null,
        ]);
    }
}
