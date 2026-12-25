<?php

namespace Modules\Management\CustomerManagement\Customer\Database\Models;

use Illuminate\Database\Eloquent\Model as EloquentModel;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Model extends EloquentModel
{
    use \App\Tenancy\Concerns\BelongsToTenant;   // SaaS: rows belong to one shop
    use \App\Support\BumpsShopCache;      // a change here drops the shop's read cache

    use HasFactory, SoftDeletes;

    protected $table = "customers";
    protected $guarded = [];
    // Money is decimal(12,2) in the database and a plain number in JSON
    protected $casts = [
        'total_spent' => 'float',
        'lifetime_discount' => 'float',
    ];

    protected static function booted()
    {
        // Blocking a customer in the admin (status inactive) also blocks their storefront login
        static::updated(function ($data) {
            if ($data->user_id && $data->wasChanged('status') && in_array($data->status, ['active', 'inactive'], true)) {
                \App\Models\CustomerAccount::whereKey($data->user_id)->update(['status' => $data->status]);
            }
        });

        static::created(function ($data) {
            $random_no = random_int(100, 999) . $data->id . random_int(100, 999);
            $slug = $data->title ?? $data->name ?? 'item';
            $slug = $slug . " " . $random_no;
            $data->slug = Str::slug($slug);
            if (strlen($data->slug) > 50) {
                $data->slug = substr($data->slug, strlen($data->slug) - 50, strlen($data->slug));
            }
            if (auth()->check()) {
                $data->creator = auth()->user()->id ?? null;
            }
            $data->save();
        });
    }

    public function scopeActive($q)
    {
        return $q->where('status', 'active');
    }

    public function scopeInactive($q)
    {
        return $q->where('status', 'inactive');
    }

}