<?php

namespace Modules\Management\MlmManagement\MlmCommission\Database\Models;

use Illuminate\Database\Eloquent\Model as EloquentModel;

class MlmReferralActivityLogModel extends EloquentModel
{
    use \App\Tenancy\Concerns\BelongsToTenant;   // SaaS: rows belong to one shop
    protected $table = "mlm_referral_activity_logs";
    protected $guarded = [];
}