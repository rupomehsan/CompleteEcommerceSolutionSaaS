<?php

namespace Modules\Management\UserManagement\User\Database\Models;

use Illuminate\Database\Eloquent\Model as EloquentModel;

class UserCardModel extends EloquentModel
{
    use \App\Tenancy\Concerns\BelongsToTenant;   // SaaS: rows belong to one shop
    protected $table = "user_cards";
    protected $guarded = [];
}