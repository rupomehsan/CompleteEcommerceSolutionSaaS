<?php

namespace Modules\Management\BlogManagement\Blog\Database\Models;

use Illuminate\Database\Eloquent\Model as EloquentModel;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Model extends EloquentModel
{
    use \App\Tenancy\Concerns\BelongsToTenant;   // SaaS: rows belong to one tenant
    use \App\Support\BumpsShopCache;      // a change here drops the shop's read cache

    use HasFactory, SoftDeletes;

    protected $table = "blogs";
    protected $guarded = [];

    protected $casts = [
        'meta_keywords' => 'json',
    ];

    protected static function booted()
    {
        static::created(function ($data) {
            $random_no = random_int(100, 999) . $data->id . random_int(100, 999);
            $slug = $data->title ?? $data->name ?? 'item';
            $slug = $slug . " " . $random_no;
            $data->slug = Str::slug($slug);
            if (strlen($data->slug) > 50) {
                $data->slug = substr($data->slug, strlen($data->slug) - 50, strlen($data->slug));
            }
            if (auth()->check()) {
                $data->creator = auth()->user()->id ?? null;
            }
            $data->save();
        });
    }

    public function scopeActive($q)
    {
        return $q->where('status', 'active');
    }

    public function scopeInactive($q)
    {
        return $q->where('status', 'inactive');
    }

    public function blogCategoryId()
    {
        return $this->belongsTo(\Modules\Management\BlogManagement\BlogCategory\Database\Models\Model::class, 'blog_category_id');
    }
    public function writerId()
    {
        return $this->belongsTo(\Modules\Management\BlogManagement\BlogWriter\Database\Models\Model::class, 'writer_id');
    }
}