<?php

namespace Modules\Management\MlmManagement\MlmWithdrawalRequest\Database\Models;

use Illuminate\Database\Eloquent\Model as EloquentModel;

class MlmWithdrawalHistoryModel extends EloquentModel
{
    use \App\Tenancy\Concerns\BelongsToTenant;   // SaaS: rows belong to one shop
    protected $table = "mlm_withdrawal_histories";
    protected $guarded = [];
}