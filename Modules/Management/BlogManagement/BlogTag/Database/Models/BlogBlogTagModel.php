<?php

namespace Modules\Management\BlogManagement\BlogTag\Database\Models;

use Illuminate\Database\Eloquent\Model as EloquentModel;

class BlogBlogTagModel extends EloquentModel
{
    use \App\Tenancy\Concerns\BelongsToTenant;   // SaaS: rows belong to one tenant

    protected $table = "blog_blog_tags";
    protected $guarded = [];
}