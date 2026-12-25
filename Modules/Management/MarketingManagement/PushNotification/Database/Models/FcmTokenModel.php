<?php

namespace Modules\Management\MarketingManagement\PushNotification\Database\Models;

use Illuminate\Database\Eloquent\Model as EloquentModel;

class FcmTokenModel extends EloquentModel
{
    use \App\Tenancy\Concerns\BelongsToTenant;   // SaaS: rows belong to one shop
    protected $table = "fcm_tokens";
    protected $guarded = [];
}