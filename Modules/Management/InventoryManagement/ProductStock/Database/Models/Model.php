<?php

namespace Modules\Management\InventoryManagement\ProductStock\Database\Models;

use Illuminate\Database\Eloquent\Model as EloquentModel;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Model extends EloquentModel
{
    use \App\Tenancy\Concerns\BelongsToTenant;   // SaaS: rows belong to one shop
    use HasFactory, SoftDeletes;

    protected $table = "product_stocks";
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

    public function productId()
    {
        return $this->belongsTo(\Modules\Management\ProductManagement\Product\Database\Models\Model::class, 'product_id');
    }
    public function productWarehouseId()
    {
        return $this->belongsTo(\Modules\Management\InventoryManagement\ProductWarehouse\Database\Models\Model::class, 'product_warehouse_id');
    }
    public function productWarehouseRoomId()
    {
        return $this->belongsTo(\Modules\Management\InventoryManagement\ProductWarehouseRoom\Database\Models\Model::class, 'product_warehouse_room_id');
    }
    public function productWarehouseRoomCartonId()
    {
        return $this->belongsTo(\Modules\Management\InventoryManagement\ProductWarehouseRoomCarton\Database\Models\Model::class, 'product_warehouse_room_carton_id');
    }
    public function productSupplierId()
    {
        return $this->belongsTo(\Modules\Management\InventoryManagement\ProductSupplier\Database\Models\Model::class, 'product_supplier_id');
    }
    public function productPurchaseOrderId()
    {
        return $this->belongsTo(\Modules\Management\InventoryManagement\ProductPurchaseOrder\Database\Models\Model::class, 'product_purchase_order_id');
    }
}