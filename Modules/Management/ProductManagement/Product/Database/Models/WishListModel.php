<?php

namespace Modules\Management\ProductManagement\Product\Database\Models;

use Illuminate\Database\Eloquent\Model as EloquentModel;

class WishListModel extends EloquentModel
{
    use \App\Tenancy\Concerns\BelongsToTenant;   // SaaS: rows belong to one shop
    protected $table = "wish_lists";
    protected $guarded = [];
}