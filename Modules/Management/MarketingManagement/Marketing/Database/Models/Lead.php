<?php

namespace Modules\Management\MarketingManagement\Marketing\Database\Models;

use Illuminate\Database\Eloquent\Model;

class Lead extends Model
{
    use \App\Tenancy\Concerns\BelongsToTenant;

    protected $table = 'marketing_leads';
    protected $guarded = [];
    protected $casts = ['attribution' => 'array'];
}
