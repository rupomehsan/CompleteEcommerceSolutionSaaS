<?php

namespace Modules\Management\ProductManagement\Product\Database\Models;

use Illuminate\Database\Eloquent\Model as EloquentModel;

class ProductImageModel extends EloquentModel
{
    use \App\Tenancy\Concerns\BelongsToTenant;   // SaaS: rows belong to one shop
    protected $table = "product_images";
    protected $guarded = [];
}