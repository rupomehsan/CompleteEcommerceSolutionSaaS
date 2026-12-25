<?php

namespace Modules\Management\InventoryManagement\ProductPurchaseOrder\Database\Models;

use Illuminate\Database\Eloquent\Model as EloquentModel;

class ProductPurchaseOrderProductModel extends EloquentModel
{
    use \App\Tenancy\Concerns\BelongsToTenant;   // SaaS: rows belong to one shop
    protected $table = "product_purchase_order_products";
    protected $guarded = [];
}