<?php

namespace Modules\Management\SaaSManagement\PlatformAdmin\Database\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;

/**
 * Platform (SaaS owner) administrator. Central, not tenant-scoped.
 * Authenticates with Sanctum tokens; shop users keep using Passport.
 */
class Model extends Authenticatable
{
    use HasApiTokens;

    protected $table = 'platform_admins';
    protected $guarded = [];
    protected $hidden = ['password'];

    protected $casts = [
        'password' => 'hashed',
    ];
}
