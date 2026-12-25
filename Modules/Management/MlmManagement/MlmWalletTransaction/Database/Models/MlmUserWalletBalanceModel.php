<?php

namespace Modules\Management\MlmManagement\MlmWalletTransaction\Database\Models;

use Illuminate\Database\Eloquent\Model as EloquentModel;

class MlmUserWalletBalanceModel extends EloquentModel
{
    use \App\Tenancy\Concerns\BelongsToTenant;   // SaaS: rows belong to one shop
    protected $table = "mlm_user_wallet_balances";
    protected $guarded = [];
}