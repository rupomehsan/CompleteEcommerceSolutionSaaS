<?php

namespace Modules\Management\OrderManagement\Order\Database\Models;

use Illuminate\Database\Eloquent\Model as EloquentModel;

class OrderItemModel extends EloquentModel
{
    use \App\Tenancy\Concerns\BelongsToTenant;   // SaaS: rows belong to one tenant
    use \App\Support\BumpsShopCache;      // a change here drops the shop's read cache

    protected $table = "order_items";
    protected $guarded = [];
    // Money is decimal(12,2) in the database and a plain number in JSON
    protected $casts = [
        'selected_attributes' => 'array',
        'unit_price' => 'float',
        'total_price' => 'float',
        'discount_per_item' => 'float',
    ];

    public function product()
    {
        return $this->belongsTo(
            \Modules\Management\ProductManagement\Product\Database\Models\Model::class,
            'product_id'
        );
    }
}