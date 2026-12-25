<?php

namespace Modules\Management\ProductManagement\Product\Database\Models;

use Illuminate\Database\Eloquent\Model as EloquentModel;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Model extends EloquentModel
{
    use \App\Tenancy\Concerns\BelongsToTenant;   // SaaS: rows belong to one shop
    use \App\Support\BumpsShopCache;      // a change here drops the shop's read cache

    use HasFactory, SoftDeletes;

    protected $table = "products";
    protected $guarded = [];
    // Money is decimal(12,2) in the database and a plain number in JSON
    protected $casts = [
        'image' => 'array',
        'regular_price' => 'float',
        'sales_price' => 'float',
        'tags' => 'array',
    ];

    /** Tags come from the form as a JSON list (chips) or a comma separated string; they are stored as a clean JSON list. */
    public function setTagsAttribute($value): void
    {
        if (is_string($value)) {
            $decoded = json_decode($value, true);
            $value = is_array($decoded) ? $decoded : preg_split('/\s*,\s*/', $value, -1, PREG_SPLIT_NO_EMPTY);
        }

        $tags = [];
        foreach ((array) $value as $tag) {
            $tag = trim(strip_tags((string) $tag));
            if ($tag !== '' && !in_array($tag, $tags, true)) {
                $tags[] = mb_substr($tag, 0, 40);
            }
        }

        $this->attributes['tags'] = $tags ? json_encode($tags, JSON_UNESCAPED_UNICODE) : null;
    }

    /** Yes/No columns: a blank form value means "no", never NULL. */
    private const FLAGS = ['has_variant', 'is_package', 'is_demo', 'is_product_qty_multiply'];

    protected static function booted()
    {
        static::saving(function ($data) {
            foreach (self::FLAGS as $flag) {
                if (array_key_exists($flag, $data->getAttributes()) && $data->getAttributes()[$flag] === null) {
                    $data->setAttribute($flag, 0);
                }
            }
        });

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