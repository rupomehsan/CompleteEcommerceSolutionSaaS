<?php

namespace Modules\Management\AccountManagement\Expense\Database\Models;

use Illuminate\Database\Eloquent\Model as EloquentModel;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Model extends EloquentModel
{
    use \App\Tenancy\Concerns\BelongsToTenant;   // SaaS: rows belong to one shop
    use HasFactory, SoftDeletes;

    protected $table = "expenses";
    protected $guarded = [];

    protected static function booted()
    {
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

    public function categoryId()
    {
        return $this->belongsTo(\Modules\Management\AccountManagement\ExpenseCategory\Database\Models\Model::class, 'category_id');
    }
    public function paymentTypeId()
    {
        return $this->belongsTo(\Modules\Management\AccountManagement\PaymentType\Database\Models\Model::class, 'payment_type_id');
    }
    public function accountId()
    {
        return $this->belongsTo(\Modules\Management\AccountManagement\AccountSubsidiaryLedger\Database\Models\Model::class, 'account_id');
    }
}