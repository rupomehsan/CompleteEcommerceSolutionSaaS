<?php

namespace Modules\Management\CustomerManagement\Wishlist\Database\Models;

use Illuminate\Database\Eloquent\Model as EloquentModel;

/** One hearted product of a storefront customer. */
class Model extends EloquentModel
{
    use \App\Tenancy\Concerns\BelongsToTenant;   // SaaS: rows belong to one shop

    protected $table = 'wishlists';
    protected $guarded = [];
}
