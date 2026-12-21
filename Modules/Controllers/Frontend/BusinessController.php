<?php

namespace Modules\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Modules\Management\BlogManagement\Blog\Database\Models\Model as Blog;
use Modules\Management\CMSManagement\Banner\Database\Models\Model as Banner;
use Modules\Management\CMSManagement\BenefitCard\Database\Models\Model as BenefitCard;
use Modules\Management\CMSManagement\HeroSection\Database\Models\Model as HeroSection;
use Modules\Management\CMSManagement\Testimonial\Database\Models\Model as Testimonial;
use Modules\Management\DeliveryManagement\DeliveryArea\Database\Models\Model as DeliveryArea;
use Modules\Management\ProductManagement\Product\Database\Models\Model as Product;
use Modules\Management\ProductManagement\ProductCategory\Database\Models\Model as Category;
use Modules\Management\ReviewManagement\Review\Database\Models\Model as Review;
use Modules\Management\SettingManagement\WebsiteSettings\Database\Models\Model as SettingTitle;

/**
 * Storefront of the Professional package (Pages/Themes/Business). Every query
 * is scoped to the current shop by the models. Pages other than the home page
 * sit behind the storefront:business middleware.
 */
class BusinessController extends Controller
{
    private const PER_PAGE = 12;

    private const SORTS = [
        'new'        => ['id', 'desc'],
        'price-low'  => ['final_price', 'asc'],
        'price-high' => ['final_price', 'desc'],
        'name'       => ['name', 'asc'],
    ];

    public function home()
    {
        return $this->page('Home', [
            'hero'         => HeroSection::active()->latest('id')->first(['heading', 'subheading', 'description', 'button_text', 'button_link', 'background_image', 'image_alt_text']),
            'banners'      => Banner::active()->where(fn ($q) => $q->whereNull('is_active')->orWhere('is_active', 'yes'))
                ->where(fn ($q) => $q->whereNull('start_date')->orWhere('start_date', '<=', now()))
                ->where(fn ($q) => $q->whereNull('end_date')->orWhere('end_date', '>=', now()))
                ->orderBy('display_order')->limit(2)->get(['id', 'title', 'description', 'banner_image', 'button_text', 'button_link', 'alt_text']),
            'featured'     => $this->cards($this->products()->where('is_featured', 1)->latest('id')->limit(8)),
            'latest'       => $this->cards($this->products()->latest('id')->limit(8)),
            'benefits'     => BenefitCard::active()->orderBy('display_order')->limit(4)->get(['id', 'title', 'description', 'icon', 'icon_image']),
            'testimonials' => Testimonial::active()->where('is_published', 1)->where('review_type', 'text')->orderBy('display_order')->limit(6)
                ->get(['id', 'customer_name', 'customer_location', 'customer_image', 'testimonial_text', 'rating']),
            'posts'        => $this->posts()->limit(3)->get()->map(fn ($post) => $this->postCard($post)),
        ]);
    }

    public function shop(Request $request)
    {
        return $this->listing($request);
    }

    public function category(Request $request, string $slug)
    {
        return $this->listing($request, $slug);
    }

    private function listing(Request $request, ?string $slug = null)
    {
        $filters = $request->validate([
            'q'    => 'nullable|string|max:100',
            'sort' => 'nullable|in:' . implode(',', array_keys(self::SORTS)),
            'min'  => 'nullable|numeric|min:0',
            'max'  => 'nullable|numeric|min:0',
        ]);

        $category = $slug ? Category::active()->where('slug', $slug)->firstOrFail(['id', 'slug', 'category_name', 'description', 'parent_category_id']) : null;
        $query    = $this->products();

        if ($category) {
            $query->whereIn('category_id', $this->withChildren($category->id));
        }
        if (!empty($filters['q'])) {
            $like = '%' . addcslashes($filters['q'], '%_\\') . '%';
            $query->where(fn ($q) => $q->where('name', 'like', $like)->orWhere('sku', 'like', $like));
        }
        if (isset($filters['min'])) {
            $query->whereRaw(Product::FINAL_PRICE_SQL . ' >= ?', [$filters['min']]);
        }
        if (isset($filters['max'])) {
            $query->whereRaw(Product::FINAL_PRICE_SQL . ' <= ?', [$filters['max']]);
        }

        [$column, $direction] = self::SORTS[$filters['sort'] ?? 'new'];
        $column === 'final_price'
            ? $query->orderByRaw(Product::FINAL_PRICE_SQL . ' ' . $direction)
            : $query->orderBy($column, $direction);

        return $this->page('Shop', [
            'category' => $category?->only(['slug', 'category_name', 'description']),
            'filters'  => $filters,
            'products' => $query->with('category')->paginate(self::PER_PAGE)->withQueryString()->through(fn ($p) => $this->card($p)),
        ]);
    }

    public function product(string $slug)
    {
        $product = $this->products()->with(['category', 'attributeOptions.attribute'])->where('slug', $slug)->firstOrFail();

        return $this->page('Product', [
            'product' => $this->card($product) + [
                'description' => $product->description,
                'images'      => $product->images(),
                'sku'         => $product->sku,
                'attributes'  => $product->attributeOptions
                    ->filter(fn ($option) => $option->attribute)
                    ->groupBy(fn ($option) => $option->attribute->name)
                    ->map(fn ($options, $name) => ['name' => $name, 'options' => $options->map(fn ($o) => ['value' => $o->option_value, 'color' => $o->color_code])->values()])
                    ->values(),
            ],
            'reviews' => Review::active()->where('product_id', $product->id)->where('is_published', 1)->latest('id')->limit(10)
                ->get(['id', 'customer_name', 'rating', 'title', 'review_text', 'verified_purchase', 'admin_response', 'created_at']),
            'related' => $this->cards($this->products()->where('category_id', $product->category_id)->whereKeyNot($product->id)->latest('id')->limit(4)),
        ]);
    }

    /** The cart lives in the browser; ?ids= brings back the current price and name of each product. */
    public function cart(Request $request)
    {
        return $this->page('Cart', ['products' => $this->cartProducts($request)]);
    }

    public function checkout(Request $request)
    {
        return $this->page('Checkout', [
            'products' => $this->cartProducts($request),
            'areas'    => DeliveryArea::active()->get(['id', 'area_name', 'delivery_charge']),
        ]);
    }

    public function blog()
    {
        return $this->page('Blog', ['posts' => $this->posts()->paginate(9)->through(fn ($post) => $this->postCard($post))]);
    }

    public function post(string $slug)
    {
        $post = $this->posts()->where('slug', $slug)->firstOrFail();

        return $this->page('Post', [
            'post'   => $this->postCard($post) + [
                'content'          => $post->content,
                'meta_title'       => $post->meta_title,
                'meta_description' => $post->meta_description,
            ],
            'others' => $this->posts()->whereKeyNot($post->id)->limit(3)->get()->map(fn ($p) => $this->postCard($p)),
        ]);
    }

    /* ───────────────────────────── helpers ───────────────────────────── */

    private function page(string $name, array $props)
    {
        return Inertia::render("Themes/Business/$name", $props + ['shop' => $this->shopInfo()]);
    }

    /** Header and footer data shared by every page. */
    private function shopInfo(): array
    {
        $keys = ['site_name', 'image', 'phone_number', 'email', 'address', 'short_description', 'business_hours', 'whatsapp_number',
            'messenger_url', 'facebook', 'instagram', 'youtube', 'meta_title', 'meta_description'];

        $settings = SettingTitle::whereIn('title', $keys)->with('setting_values')->get()
            ->mapWithKeys(fn ($row) => [$row->title => $row->setting_values->first()?->value]);

        return [
            'settings'   => $settings,
            'categories' => Category::active()->orderBy('display_order')->orderBy('id')
                ->get(['id', 'slug', 'category_name', 'category_image', 'parent_category_id']),
            'has_blog'   => $this->posts()->exists(),
        ];
    }

    private function products(): Builder
    {
        return Product::query()->where('status', 'active');
    }

    private function cards(Builder $query)
    {
        return $query->with('category')->get()->map(fn ($product) => $this->card($product));
    }

    private function card(Product $product): array
    {
        $price = $product->finalPrice();

        return [
            'id'       => $product->id,
            'slug'     => $product->slug,
            'name'     => $product->name,
            'image'    => $product->images()[0] ?? null,
            'price'    => $price,
            'old'      => $product->regular_price > $price ? $product->regular_price : null,
            'category' => $product->category?->category_name,
            'in_stock' => $product->quantity === null || $product->quantity > 0,
        ];
    }

    private function cartProducts(Request $request)
    {
        $ids = collect(explode(',', (string) $request->query('ids')))->filter(fn ($id) => ctype_digit($id))->unique()->take(100);

        return $ids->isEmpty() ? [] : $this->cards($this->products()->whereIn('id', $ids));
    }

    /** The category and everything below it. */
    private function withChildren(int $id): array
    {
        $parents = Category::active()->pluck('parent_category_id', 'id');
        $ids     = [$id];

        for ($i = 0; $i < count($ids); $i++) {
            foreach ($parents as $child => $parent) {
                if ((int) $parent === $ids[$i] && !in_array($child, $ids, true)) {
                    $ids[] = $child;
                }
            }
        }

        return $ids;
    }

    private function posts(): Builder
    {
        return Blog::active()->where('is_published', 1)
            ->where(fn ($q) => $q->whereNull('publish_date')->orWhere('publish_date', '<=', now()))
            ->latest('id');
    }

    private function postCard(Blog $post): array
    {
        return [
            'slug'    => $post->slug,
            'title'   => $post->title,
            'excerpt' => str(strip_tags((string) ($post->short_description ?: $post->content)))->squish()->limit(140)->toString(),
            'image'   => $post->thumbnail_image,
            'date'    => $post->publish_date ?: $post->created_at?->toDateString(),
        ];
    }
}
