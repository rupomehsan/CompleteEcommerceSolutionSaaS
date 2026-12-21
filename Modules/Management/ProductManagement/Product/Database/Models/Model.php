<?php

namespace Modules\Management\ProductManagement\Product\Database\Models;

use Illuminate\Database\Eloquent\Model as EloquentModel;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Model extends EloquentModel
{
    use \App\Tenancy\Concerns\BelongsToTenant;   // SaaS: rows belong to one shop

    use HasFactory, SoftDeletes;

    protected $table = "products";
    protected $guarded = [];
    // Money is decimal(12,2) in the database and a plain number in JSON
    protected $casts = [
        'image' => 'array',
        'regular_price' => 'float',
        'sales_price' => 'float',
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

    /** SQL twin of finalPrice(), for sorting and filtering. */
    public const FINAL_PRICE_SQL = '(CASE WHEN sales_price > 0 AND sales_price < regular_price THEN sales_price ELSE COALESCE(regular_price, 0) END)';

    /** What the buyer pays: the sales price only counts when it is a real discount. */
    public function finalPrice(): float
    {
        $regular = (float) ($this->regular_price ?? 0);
        $sales   = (float) ($this->sales_price ?? 0);

        return ($sales > 0 && $sales < $regular) ? $sales : $regular;
    }

    /** Image paths; a single path saved by an old form counts as a list of one. */
    public function images(): array
    {
        return array_values(array_filter((array) $this->image));
    }

    public function category()
    {
        return $this->belongsTo(
            \Modules\Management\ProductManagement\ProductCategory\Database\Models\Model::class,
            'category_id'
        );
    }

    public function getCategoryNameAttribute(): ?string
    {
        if (!$this->category) return null;
        $parent = $this->category->parent;
        return $parent
            ? $parent->category_name . ' › ' . $this->category->category_name
            : $this->category->category_name;
    }

    protected $appends = ['category_name'];

    public function attributeOptions()
    {
        return $this->belongsToMany(
            \Modules\Management\ProductManagement\Attribute\Database\Models\AttributeOptionModel::class,
            'product_attribute_options',
            'product_id',
            'attribute_option_id'
        );
    }

}