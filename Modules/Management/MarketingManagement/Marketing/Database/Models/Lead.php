<?php

namespace Modules\Management\MarketingManagement\Marketing\Database\Models;

use Illuminate\Database\Eloquent\Model;

class Lead extends Model
{
    use \App\Tenancy\Concerns\BelongsToTenant;
    use \App\Support\BumpsShopCache;      // a change here drops the shop's read cache

    protected $table = 'marketing_leads';
    protected $guarded = [];
    protected $casts = ['attribution' => 'array'];
}
