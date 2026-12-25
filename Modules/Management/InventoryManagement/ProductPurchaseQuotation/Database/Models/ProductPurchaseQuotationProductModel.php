<?php

namespace Modules\Management\InventoryManagement\ProductPurchaseQuotation\Database\Models;

use Illuminate\Database\Eloquent\Model as EloquentModel;

class ProductPurchaseQuotationProductModel extends EloquentModel
{
    use \App\Tenancy\Concerns\BelongsToTenant;   // SaaS: rows belong to one shop
    protected $table = "product_purchase_quotation_products";
    protected $guarded = [];
}