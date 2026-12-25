<?php

namespace Modules\Management\OrderManagement\Order\Database\Models;

use Illuminate\Database\Eloquent\Model as EloquentModel;

class ShippingInfoModel extends EloquentModel
{
    use \App\Tenancy\Concerns\BelongsToTenant;   // SaaS: rows belong to one shop
    protected $table = "shipping_infos";
    protected $guarded = [];
}