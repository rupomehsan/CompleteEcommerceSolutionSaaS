<?php

namespace Modules\Management\InventoryManagement\ProductSupplier\Database\Models;

use Illuminate\Database\Eloquent\Model as EloquentModel;

class ProductSupplierContactModel extends EloquentModel
{
    use \App\Tenancy\Concerns\BelongsToTenant;   // SaaS: rows belong to one shop
    protected $table = "product_supplier_contacts";
    protected $guarded = [];
}