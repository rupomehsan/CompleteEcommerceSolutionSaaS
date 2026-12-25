<?php

namespace Modules\Management\OrderManagement\OrderExchange\Database\Models;

use Illuminate\Database\Eloquent\Model as EloquentModel;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Model extends EloquentModel
{
    use \App\Tenancy\Concerns\BelongsToTenant;   // SaaS: rows belong to one shop
    use HasFactory, SoftDeletes;

    protected $table = "order_exchanges";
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

    public function orderId()
    {
        return $this->belongsTo(\Modules\Management\OrderManagement\Order\Database\Models\Model::class, 'order_id');
    }
    public function orderReturnId()
    {
        return $this->belongsTo(\Modules\Management\OrderManagement\OrderReturn\Database\Models\Model::class, 'order_return_id');
    }
    public function oldProductId()
    {
        return $this->belongsTo(\Modules\Management\ProductManagement\Product\Database\Models\Model::class, 'old_product_id');
    }
    public function newProductId()
    {
        return $this->belongsTo(\Modules\Management\ProductManagement\Product\Database\Models\Model::class, 'new_product_id');
    }
}