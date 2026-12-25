<?php

namespace Modules\Management\CrmManagement\SupportTicket\Database\Models;

use Illuminate\Database\Eloquent\Model as EloquentModel;

class SupportMessageModel extends EloquentModel
{
    use \App\Tenancy\Concerns\BelongsToTenant;   // SaaS: rows belong to one shop
    protected $table = "support_messages";
    protected $guarded = [];
}