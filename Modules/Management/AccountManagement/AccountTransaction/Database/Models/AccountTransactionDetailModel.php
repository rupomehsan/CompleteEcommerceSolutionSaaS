<?php

namespace Modules\Management\AccountManagement\AccountTransaction\Database\Models;

use Illuminate\Database\Eloquent\Model as EloquentModel;

class AccountTransactionDetailModel extends EloquentModel
{
    use \App\Tenancy\Concerns\BelongsToTenant;   // SaaS: rows belong to one shop
    protected $table = "account_transaction_details";
    protected $guarded = [];
}