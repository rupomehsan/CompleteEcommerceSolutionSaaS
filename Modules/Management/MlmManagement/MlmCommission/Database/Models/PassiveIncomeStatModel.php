<?php

namespace Modules\Management\MlmManagement\MlmCommission\Database\Models;

use Illuminate\Database\Eloquent\Model as EloquentModel;

class PassiveIncomeStatModel extends EloquentModel
{
    use \App\Tenancy\Concerns\BelongsToTenant;   // SaaS: rows belong to one shop
    protected $table = "passive_income_stats";
    protected $guarded = [];
}