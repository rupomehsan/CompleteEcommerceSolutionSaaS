<?php

namespace Modules\Management\AccountManagement\PurchasePayment\Database\Models;

use Illuminate\Database\Eloquent\Model as EloquentModel;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Model extends EloquentModel
{
    use \App\Tenancy\Concerns\BelongsToTenant;   // SaaS: rows belong to one shop
    use HasFactory, SoftDeletes;

    protected $table = "purchase_payments";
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

    public function purchaseId()
    {
        return $this->belongsTo(\Modules\Management\InventoryManagement\ProductPurchaseOrder\Database\Models\Model::class, 'purchase_id');
    }
    public function supplierId()
    {
        return $this->belongsTo(\Modules\Management\InventoryManagement\ProductSupplier\Database\Models\Model::class, 'supplier_id');
    }
    public function accountId()
    {
        return $this->belongsTo(\Modules\Management\AccountManagement\AccountSubsidiaryLedger\Database\Models\Model::class, 'account_id');
    }
}