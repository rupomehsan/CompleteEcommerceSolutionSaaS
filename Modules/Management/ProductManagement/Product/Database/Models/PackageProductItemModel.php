<?php

namespace Modules\Management\ProductManagement\Product\Database\Models;

use Illuminate\Database\Eloquent\Model as EloquentModel;

class PackageProductItemModel extends EloquentModel
{
    use \App\Tenancy\Concerns\BelongsToTenant;   // SaaS: rows belong to one shop
    protected $table = "package_product_items";
    protected $guarded = [];
}