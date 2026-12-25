<?php

namespace Modules\Management\MlmManagement\MlmCommission\Database\Models;

use Illuminate\Database\Eloquent\Model as EloquentModel;

class MlmCommissionLogModel extends EloquentModel
{
    use \App\Tenancy\Concerns\BelongsToTenant;   // SaaS: rows belong to one shop
    protected $table = "mlm_commission_logs";
    protected $guarded = [];
}