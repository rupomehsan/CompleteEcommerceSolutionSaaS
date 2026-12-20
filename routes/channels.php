<?php

use Illuminate\Support\Facades\Broadcast;

/*
|--------------------------------------------------------------------------
| Broadcast Channels
|--------------------------------------------------------------------------
|
| Here you may register all of the event broadcasting channels that your
| application supports. The given channel authorization callbacks are
| used to check if an authenticated user can listen to the channel.
|
*/

Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});

// SaaS: only users of that shop, and only on that shop's domain.
Broadcast::channel('tenant.{tenantId}.orders', function ($user, $tenantId) {
    return tenancy()->check()
        && (int) tenancy()->id() === (int) $tenantId
        && (int) $user->tenant_id === (int) $tenantId;
});
