<?php

namespace Database\Seeders;

use App\Jobs\ProvisionTenantContent;
use Illuminate\Database\Eloquent\Model as Eloquent;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Modules\Management\BlogManagement\Blog\Database\Models\Model as Blog;
use Modules\Management\BlogManagement\BlogCategory\Database\Models\Model as BlogCategory;
use Modules\Management\CMSManagement\Banner\Database\Models\Model as Banner;
use Modules\Management\CMSManagement\HeroSection\Database\Models\Model as Hero;
use Modules\Management\CMSManagement\Testimonial\Database\Models\Model as Testimonial;
use Modules\Management\FAQManagement\FAQ\Database\Models\Model as Faq;
use Modules\Management\OrderManagement\Order\Database\Models\Model as Order;
use Modules\Management\OrderManagement\Order\Database\Models\OrderItemModel as OrderItem;
use Modules\Management\ProductManagement\Attribute\Database\Models\AttributeOptionModel;
use Modules\Management\ProductManagement\Attribute\Database\Models\Model as Attribute;
use Modules\Management\ProductManagement\Product\Database\Models\Model as Product;
use Modules\Management\ProductManagement\ProductCategory\Database\Models\Model as Category;
use Modules\Management\ReviewManagement\Review\Database\Models\Model as Review;

/**
 * The Professional demo shop as a borka / abaya store ("Shokher Borka"):
 * 50 products with their photos (public/uploads/ProductManagement/borka), categories, size options,
 * shop settings, hero slides, banners, FAQs, blog posts, testimonials, reviews and the demo orders.
 *
 *   php artisan db:seed --class="Database\Seeders\BorkaDemoSeeder"          (the demo-pro shop)
 *   SHOP=my-shop php artisan db:seed --class="Database\Seeders\BorkaDemoSeeder"
 *
 * It works on top of the generic demo content: rows that already exist are rewritten in place (so ids,
 * and everything that points at them, stay valid) and missing ones are added. Running it again changes nothing.
 * The photos are shrunk once into public/uploads/demo-borka (the originals are 2-4 MB each).
 */
class BorkaDemoSeeder extends Seeder
{
    private const SOURCE = 'uploads/ProductManagement/borka';
    private const WEB    = 'uploads/demo-borka';

    public function run(): void
    {
        $tenant = tenant();
        if (!$tenant) {
            $slug   = env('SHOP') ?: config('tenancy.demo_shops.pro', 'demo-pro');
            $tenant = \Modules\Management\SaaSManagement\Tenant\Database\Models\Model::where('slug', $slug)->firstOrFail();
            tenancy()->runAs($tenant, fn () => $this->run());
            return;
        }

        $catalog = self::catalog();
        if (!$catalog) {
            $this->command?->warn('No photos found in public/' . self::SOURCE . ' - nothing to do.');
            return;
        }

        Eloquent::unguarded(function () use ($catalog) {
            $categories = $this->categories();
            $sizes      = $this->sizes();
            $colors     = $this->colors();
            $this->deliveryAreas();
            $this->lookups = $this->lookups();
            $products   = $this->products($catalog, $categories, $sizes, $colors);

            $this->settings();
            $this->hero();
            $this->banners($catalog);
            $this->faqs();
            $this->blog();
            $this->testimonials();
            $this->reviews($products);
            $this->orders($products);
        });

        \Illuminate\Support\Facades\Cache::flush();
    }

    /* ───────────────────────────── photos ───────────────────────────── */

    /**
     * Products found in the photo folder, in serial order:
     * [['no' => 1, 'name' => 'Fulbahar Koti Borka', 'files' => ['01 … - 1.jpg', '01 … - 2.jpg']], …]
     *
     * @return array<int, array{no: int, name: string, files: string[]}>
     */
    public static function catalog(): array
    {
        $dir = public_path(self::SOURCE);
        if (!is_dir($dir)) {
            return [];
        }

        $items = [];
        foreach (glob($dir . '/*.{jpg,jpeg,png,webp}', GLOB_BRACE) ?: [] as $file) {
            if (preg_match('/^(\d+)\s+(.+?)\s+-\s+(\d+)\.\w+$/u', basename($file), $m)) {
                $no = (int) $m[1];
                $items[$no]['no']   = $no;
                $items[$no]['name'] = trim($m[2]);
                $items[$no]['files'][(int) $m[3]] = basename($file);
            }
        }
        ksort($items);

        return array_map(function ($item) {
            ksort($item['files']);
            $item['files'] = array_values($item['files']);
            return $item;
        }, array_values($items));
    }

    /** Web-size copy of one photo (max 1400 px, ~200 KB); made once. Returns the path stored on the product. */
    private function webCopy(string $file, int $no, string $name, int $n): string
    {
        $target = sprintf('%s/%02d-%d.jpg', self::WEB, $no, $n);
        $full   = public_path($target);

        if (!is_file($full)) {
            @mkdir(dirname($full), 0775, true);
            @ini_set('memory_limit', '768M');
            $source = public_path(self::SOURCE . '/' . $file);
            $image  = @imagecreatefromstring((string) file_get_contents($source));
            if (!$image) {
                return self::SOURCE . '/' . $file;   // cannot shrink: use the original
            }
            $w = imagesx($image);
            $h = imagesy($image);
            $scale = min(1, 1400 / max($w, $h));
            if ($scale < 1) {
                $image = imagescale($image, (int) round($w * $scale), (int) round($h * $scale), IMG_BICUBIC);
            }
            imagejpeg($image, $full, 82);
            imagedestroy($image);
        }

        return $target;
    }

    /* ─────────────────────────── categories & sizes ─────────────────────────── */

    private const CATEGORIES = [
        'adjust'  => ['অ্যাডজাস্ট কোটি বোরকা', 'কোমরে অ্যাডজাস্টেবল ফিটিং — সবার গড়নে মানানসই কোটি বোরকা।'],
        'koti'    => ['কোটি বোরকা', 'সামনে কোটি স্টাইল আর সূক্ষ্ম এমব্রয়ডারির বোরকা।'],
        'borka'   => ['এমব্রয়ডারি বোরকা', 'হাতের কাজ করা প্রিমিয়াম বোরকা — বিয়ে, ঈদ আর বিশেষ দিনের জন্য।'],
        'abaya'   => ['আবায়া', 'ঢিলেঢালা কাটের আধুনিক আবায়া, অফিস ও আউটিংয়ের জন্য।'],
        'gown'    => ['গাউন বোরকা', 'ফ্লেয়ার্ড কাটের গাউন বোরকা — চলাফেরায় স্বচ্ছন্দ।'],
        'set'     => ['সেট কালেকশন', 'বোরকা, ওড়না আর হিজাব একসাথে — ম্যাচিং সেট।'],
    ];

    /** @return array<string, int> key => category id */
    private function categories(): array
    {
        $existing = Category::query()->orderBy('id')->get()->values();
        $ids = [];
        $i = 0;

        foreach (self::CATEGORIES as $key => [$name, $about]) {
            $row = $existing[$i] ?? new Category();
            $row->fill([
                'category_name' => $name, 'description' => $about, 'category_image' => 'default.png',
                'display_order' => ++$i, 'parent_category_id' => null, 'status' => 'active',
            ])->save();
            $row->forceFill(['slug' => Str::slug($name) ?: 'category-' . $row->id])->save();
            $ids[$key] = $row->id;
        }
        // the old generic categories that are left over leave the shop (they stay in the trash)
        foreach ($existing->slice(count(self::CATEGORIES)) as $old) {
            $old->delete();
        }

        return $ids;
    }

    /** @var array{brand_id: int, unit_id: int, flag_id: int} */
    private array $lookups = [];

    /** The brand, unit and flag every demo product points at */
    private function lookups(): array
    {
        $ns = 'Modules\\Management\\ProductManagement\\';
        $make = fn (string $module, array $find, array $more = []) => (int) ($ns . $module . '\\Database\\Models\\Model')::query()->firstOrCreate($find, $more)->id;

        return [
            'brand_id' => $make('Brand', ['name' => 'Shokher Borka'], ['featured' => 1, 'status' => 'active']),
            'unit_id'  => $make('Unit', ['name' => 'Piece'], ['status' => 'active']),
            'flag_id'  => $make('Flag', ['name' => 'New'], ['featured' => 1, 'status' => 'active']),
        ];
    }

    /** Delivery charges by place; checkout picks the most specific one (Dhaka city, then Dhaka division, then everywhere else) */
    private function deliveryAreas(): void
    {
        $tidy = new \Modules\Management\SaaSManagement\Tenant\Database\Seeders\Pro\GeoSeeder();
        $tidy->tidy = true;
        $tidy->run();

        foreach ([
            ['Dhaka division (outside Dhaka city)', 'Dhaka', '', '', 100, 2],
            ['Chattogram city', 'Chattogram', 'Chattogram', '', 110, 2],
        ] as [$name, $division, $district, $thana, $charge, $days]) {
            \Modules\Management\DeliveryManagement\DeliveryArea\Database\Models\Model::query()->firstOrCreate(
                ['area_name' => $name],
                ['division' => $division, 'district' => $district, 'thana' => $thana, 'delivery_charge' => $charge, 'delivery_days' => $days, 'is_available' => 'yes', 'cod_available' => 'yes']
            );
        }
    }

    /** Swatch colour of each colour name used in the product names */
    private const SWATCH = [
        'black' => '#111111', 'koliza' => '#5a1020', 'dusty rose' => '#c48a8f', 'mushroom beige' => '#b9a79a', 'dusty purple' => '#8c6f8f',
        'multicolour' => '#a05a9e', 'teal blue' => '#2a7f86', 'mauve pink' => '#c08aa6', 'deep bisket' => '#a47c5b', 'beige' => '#d8c3a5',
        'olive' => '#6b6b2f', 'brown' => '#6b4423', 'blue' => '#2b4c8c', 'coffee' => '#4b2e1f', 'deep onion' => '#6e2c4a', 'nude pink' => '#e8b8b0',
        'seagreen' => '#2e8b6e',
    ];

    /** @return int[] option ids of the Colour attribute, keyed by the colour name as written in the product names */
    private function colors(): array
    {
        $attribute = Attribute::query()->where('name', 'Color')->first()
            ?? Attribute::create(['name' => 'Color', 'description' => 'Product color variants', 'display_order' => 1, 'is_active' => 'yes']);

        $ids = [];
        $order = 30;
        foreach (self::SWATCH as $key => $hex) {
            $ids[$key] = AttributeOptionModel::query()->firstOrCreate(
                ['attribute_id' => $attribute->id, 'option_value' => self::COLORS[$key] ?? $key],
                ['color_code' => $hex, 'display_order' => $order++, 'is_active' => 'yes']
            )->id;
        }

        return $ids;
    }

    /** @return int[] option ids of the borka sizes (body length in inches) */
    private function sizes(): array
    {
        $attribute = Attribute::query()->where('name', 'Size')->first()
            ?? Attribute::create(['name' => 'Size', 'description' => 'Clothing and apparel sizes', 'display_order' => 2, 'is_active' => 'yes']);

        $ids = [];
        foreach ([52, 54, 56, 58, 60] as $i => $length) {
            $ids[$length] = AttributeOptionModel::query()->firstOrCreate(
                ['attribute_id' => $attribute->id, 'option_value' => (string) $length],
                ['color_code' => null, 'display_order' => 20 + $i, 'is_active' => 'yes']
            )->id;
        }

        return $ids;
    }

    /* ───────────────────────────── products ───────────────────────────── */

    /** What a name says about the product: category key, Bangla type, fabric line and the selling point. */
    private static function kind(string $name): array
    {
        $n = Str::lower($name);
        return match (true) {
            str_contains($n, 'adjust koti') => ['adjust', 'অ্যাডজাস্ট কোটি বোরকা', 'প্রিমিয়াম নিদা', 'কোমরের দুই পাশে অ্যাডজাস্টেবল ফিটিং, তাই সব গড়নে আরামদায়ক', 3750],
            str_contains($n, 'gown')        => ['gown', 'গাউন বোরকা', 'ক্রেপ জর্জেট', 'ফ্লেয়ার্ড গাউন কাট, চলাফেরায় স্বচ্ছন্দ', 4250],
            str_contains($n, 'set')         => ['set', 'বোরকা সেট', 'প্রিমিয়াম নিদা', 'বোরকা, ওড়না ও হিজাব একসাথে ম্যাচিং সেটে', 4950],
            str_contains($n, 'abaya')       => ['abaya', 'আবায়া', 'কোরিয়ান নিদা', 'ঢিলেঢালা মডার্ন কাট আর হাতে সূক্ষ্ম কাজ', 4450],
            str_contains($n, 'koti')        => ['koti', 'কোটি বোরকা', 'প্রিমিয়াম নিদা', 'সামনে কোটি স্টাইল ডিজাইন, গলা ও হাতায় এমব্রয়ডারি', 3450],
            str_contains($n, 'premium')     => ['borka', 'প্রিমিয়াম বোরকা', 'ইম্পোর্টেড নিদা', 'ফিনিশিং আর কাপড়ের মানে সেরা — বিশেষ দিনের জন্য', 5450],
            default                         => ['borka', 'এমব্রয়ডারি বোরকা', 'প্রিমিয়াম নিদা', 'হাতের কাজের এমব্রয়ডারি, গলা ও হাতায় আলাদা সৌন্দর্য', 3950],
        };
    }

    private const COLORS = [
        'black' => 'কালো', 'koliza' => 'কলিজা', 'dusty rose' => 'ডাস্টি রোজ', 'mushroom beige' => 'মাশরুম বেইজ', 'dusty purple' => 'ডাস্টি পার্পল',
        'multicolour' => 'মাল্টিকালার', 'teal blue' => 'টিল ব্লু', 'mauve pink' => 'মভ পিঙ্ক', 'deep bisket' => 'ডিপ বিস্কিট', 'beige' => 'বেইজ',
        'olive' => 'অলিভ', 'brown' => 'ব্রাউন', 'blue' => 'নীল', 'coffee' => 'কফি', 'deep onion' => 'ডিপ অনিয়ন', 'nude pink' => 'নিউড পিঙ্ক',
        'seagreen' => 'সি-গ্রিন',
    ];

    private static function color(string $name): ?string
    {
        if (!preg_match('/\(([^)]+)\)/', $name, $m)) {
            return null;
        }
        $key = Str::lower(trim($m[1]));

        return self::COLORS[$key] ?? trim($m[1]);
    }

    private static function table(array $rows, ?array $head = null): string
    {
        $html = '<table>';
        if ($head) {
            $html .= '<thead><tr>' . implode('', array_map(fn ($h) => "<th>$h</th>", $head)) . '</tr></thead>';
        }
        $html .= '<tbody>';
        foreach ($rows as $row) {
            $html .= '<tr>' . ($head
                ? implode('', array_map(fn ($cell) => "<td>$cell</td>", $row))
                : "<th>{$row[0]}</th><td>{$row[1]}</td>") . '</tr>';
        }

        return $html . '</tbody></table>';
    }

    /** @return Product[] the 50 products, in serial order */
    private function products(array $catalog, array $categories, array $sizes, array $colors): array
    {
        $existing = Product::query()->orderBy('id')->get()->values();
        $sizeChart = self::table(
            [['৫২', '৪০', '২২'], ['৫৪', '৪২', '২২.৫'], ['৫৬', '৪৪', '২৩'], ['৫৮', '৪৬', '২৩.৫'], ['৬০', '৪৮', '২৪']],
            ['সাইজ (লম্বা, ইঞ্চি)', 'বুক (ইঞ্চি)', 'হাতা (ইঞ্চি)']
        );
        $out = [];
        $cover = [];   // category key => photo of its first product

        foreach ($catalog as $i => $item) {
            [$key, $type, $fabric, $feature, $base] = self::kind($item['name']);
            $color = self::color($item['name']);
            $price = $base + (($item['no'] * 37) % 6) * 100;
            $sale  = $item['no'] % 3 === 0 ? (int) (round($price * 0.88 / 10) * 10) : null;
            $colorLine = $color ? "{$color} রঙের " : '';

            $images = [];
            foreach ($item['files'] as $n => $file) {
                $images[] = $this->webCopy($file, $item['no'], $item['name'], $n + 1);
            }

            $data = [
                'name'              => $item['name'],
                'description'       => "<p><b>{$item['name']}</b> — {$colorLine}{$type}। {$feature}।</p>"
                    . "<p>কাপড়: {$fabric}। ঠান্ডা ও আরামদায়ক, সারাদিন পরলেও গরম লাগে না। সাথে মানানসই ওড়না দেওয়া হয়।</p>"
                    . '<ul><li>ছবির সাথে হুবহু মিল — আমরা নিজেদের শোরুমে তোলা ছবি দিই</li><li>নিজের মাপের সাইজ চার্ট দেখে সাইজ বেছে নিন</li><li>ক্যাশ অন ডেলিভারি, পণ্য হাতে পেয়ে দেখে টাকা দিন</li></ul>',
                'short_description' => "{$colorLine}{$type} — {$feature}।",
                'image'             => $images,
                'regular_price'     => $price,
                'sales_price'       => $sale,
                'category_id'       => $categories[$key],
                'sku'               => sprintf('SKB-%03d', $item['no']),
                'is_featured'       => $item['no'] % 5 === 1 ? 1 : 0,
                'quantity'          => 12 + ($item['no'] * 7) % 49,
                'weight'            => '0.85',
                ...$this->lookups,
                'product_type'      => $type,
                'code'              => sprintf('SKB-%03d', $item['no']),
                'chest'             => '40–48"',
                'length'            => '52–60"',
                'sleeve'            => '22–24"',
                'size_ratio'        => '52:54:56:58:60 = 1:2:2:2:1',
                'fabrication'       => $fabric,
                'fabrication_gsm_ounce' => '200 GSM',
                'low_stock'         => 5,
                'reward_points'     => 20,
                'tags'              => array_values(array_filter(['বোরকা', $type, $color, 'এমব্রয়ডারি'])),
                'specification'     => self::table(array_values(array_filter([
                    ['ওড়না', 'সাথে দেওয়া হয়'], ['কাজের ধরন', 'এমব্রয়ডারি ও স্টোন ওয়ার্ক'], ['ধোয়ার নিয়ম', 'ঠান্ডা পানিতে হালকা হাতে ধুয়ে ছায়ায় শুকান'],
                ]))),
                'size_chart'        => $sizeChart,
                'warranty_policy'   => '<ul><li>সেলাই ও কাপড়ের ত্রুটিতে ৭ দিনের গ্যারান্টি।</li><li>সাইজ না মিললে পণ্য হাতে পাওয়ার ৩ দিনের মধ্যে বদলে দেওয়া হবে (অব্যবহৃত ও ট্যাগসহ)।</li><li>ফেরত বা বদলের কুরিয়ার খরচ আমরা বহন করি।</li></ul>',
                'status'            => 'active',
            ];

            $cover[$key] ??= $images[0];
            $product = $existing[$i] ?? new Product();
            $product->fill($data)->save();
            $product->forceFill(['slug' => substr(Str::slug($item['name']) . '-' . $product->id, -50)])->saveQuietly();
            $options = array_values(array_intersect_key($sizes, array_flip(self::lengthsFor($item['no']))));
            if (preg_match('/\(([^)]+)\)/', $item['name'], $cm) && isset($colors[Str::lower(trim($cm[1]))])) {
                $options[] = $colors[Str::lower(trim($cm[1]))];
            }
            $product->attributeOptions()->sync($options);
            $out[] = $product;
        }

        // the round category pictures on the home page
        foreach ($cover as $key => $image) {
            Category::query()->whereKey($categories[$key])->update(['category_image' => $image]);
        }

        // generic products beyond the borka range leave the shop (they stay in the trash)
        foreach ($existing->slice(count($catalog)) as $old) {
            $old->delete();
        }

        return $out;
    }

    /** Most borkas come in 52-58, some also in 60 */
    private static function lengthsFor(int $no): array
    {
        return $no % 4 === 0 ? [52, 54, 56, 58, 60] : [52, 54, 56, 58];
    }

    /* ───────────────────────────── shop content ───────────────────────────── */

    private function settings(): void
    {
        $values = [
            'site_name'         => 'Shokher Borka',
            'meta_title'        => 'Shokher Borka — প্রিমিয়াম বোরকা ও আবায়া',
            'meta_description'  => 'এমব্রয়ডারি বোরকা, কোটি বোরকা, আবায়া আর গাউন বোরকার বিশ্বস্ত অনলাইন শপ। সারা বাংলাদেশে ক্যাশ অন ডেলিভারি।',
            'short_description' => 'প্রিমিয়াম নিদা কাপড়ে হাতের কাজের বোরকা, আবায়া ও কোটি বোরকা — নিজেদের কারখানায় তৈরি, সারা বাংলাদেশে ক্যাশ অন ডেলিভারি।',
            'slogan'            => 'শালীনতায় সৌন্দর্য — শখের বোরকা',
            'marquee'           => 'ঈদ কালেকশন এসে গেছে — নির্বাচিত বোরকায় ১২% পর্যন্ত ছাড় | সারা দেশে ক্যাশ অন ডেলিভারি | সাইজ না মিললে ৩ দিনে বদল',
            'phone_numbers'     => '01711-223344, 01811-223344',
            'whatsapp'          => '8801711223344',
            'email'             => 'hello@shokherborka.example',
            'address'           => 'শপ ২১৪, বসুন্ধরা সিটি শপিং কমপ্লেক্স, পান্থপথ, ঢাকা-১২১৫',
            'opening_time'      => '10:00 AM',
            'closing_time'      => '10:00 PM',
            'courier_partners'  => 'Pathao, Steadfast, RedX, Sundarban',
            'brand_color'       => '#8a1538',
            'default_language'  => 'bn',
            'copy_right'        => '© ' . now()->year . ' Shokher Borka. সর্বস্বত্ব সংরক্ষিত।',
        ];
        foreach ($values as $key => $value) {
            ProvisionTenantContent::setSetting($key, $value);
        }
    }

    private function hero(): void
    {
        $slides = [
            ['ঈদ কালেকশন', 'এমব্রয়ডারি বোরকার নতুন সংগ্রহ', 'হাতের কাজ, প্রিমিয়াম নিদা আর নিখুঁত ফিনিশিং — ঈদের জন্য বাছাই করা ৫০টি ডিজাইন।', 'কালেকশন দেখুন', '/shop', null],
            ['কোটি বোরকা', 'সামনে কোটি স্টাইল, সাথে অ্যাডজাস্টেবল ফিট', 'কোমরে অ্যাডজাস্ট করে নিন নিজের মাপে। কালো, কলিজা, অলিভ সহ ১৫+ রং।', 'কোটি বোরকা দেখুন', '/category/' . Str::slug('কোটি বোরকা'), '#1f2a37'],
            ['সাইজ গাইড', 'সঠিক সাইজ বেছে নিন, ঝামেলা ছাড়াই', 'না মিললে ৩ দিনের মধ্যে বদল — ফেরতের কুরিয়ার খরচ আমাদের।', 'নতুন পণ্য দেখুন', '/shop?sort=new', '#a16207'],
        ];
        $rows = Hero::query()->orderBy('display_order')->orderBy('id')->get()->values();
        foreach ($slides as $i => [$sub, $head, $about, $button, $link, $bg]) {
            $row = $rows[$i] ?? new Hero();
            $row->fill([
                'subheading' => $sub, 'heading' => $head, 'description' => $about, 'button_text' => $button, 'button_link' => $link,
                'background_color' => $bg, 'background_image' => null, 'type' => 'image', 'is_active' => 'yes', 'display_order' => $i + 1,
            ])->save();
        }
    }

    private function banners(array $catalog): void
    {
        $pick = fn (int $no) => collect($catalog)->firstWhere('no', $no);
        $banners = [
            [$pick(21), 'ঈদ অফার', 'নির্বাচিত বোরকায় ১২% ছাড় — সীমিত সময়ের জন্য।', '/shop?sort=price-low'],
            [$pick(44), 'নতুন এসেছে', 'অ্যাডজাস্ট কোটি বোরকা — সব গড়নে মানানসই।', '/category/' . Str::slug('অ্যাডজাস্ট কোটি বোরকা')],
        ];
        $rows = Banner::query()->orderBy('id')->get()->values();

        foreach ($banners as $i => [$item, $title, $about, $link]) {
            $row = $rows[$i] ?? new Banner();
            $image = $item ? $this->webCopy($item['files'][0], $item['no'], $item['name'], 1) : 'default.png';
            $row->fill([
                'title' => $title, 'description' => $about, 'banner_image' => $image, 'banner_image_mobile' => $image,
                'button_text' => 'দেখুন', 'button_link' => $link, 'alt_text' => $title, 'is_active' => 'yes', 'display_order' => $i + 1,
            ])->save();
        }
    }

    private function faqs(): void
    {
        $faqs = [
            ['আমার সাইজ কীভাবে বুঝব?', 'প্রতিটি পণ্যের পাতায় সাইজ চার্ট আছে। কাঁধ থেকে পায়ের পাতা পর্যন্ত লম্বা মেপে নিন। দুই সাইজের মাঝামাঝি হলে বড়টি নেওয়া ভালো। চাইলে WhatsApp এ মাপ পাঠালে আমরাই সাইজ বলে দেব।', 'সাইজ'],
            ['সাইজ না মিললে বদল করা যাবে?', 'হ্যাঁ। পণ্য হাতে পাওয়ার ৩ দিনের মধ্যে অব্যবহৃত ও ট্যাগসহ অবস্থায় বদলে দেওয়া হয়। ফেরতের কুরিয়ার খরচ আমরা বহন করি।', 'বদল ও ফেরত'],
            ['ছবির রঙের সাথে আসল রঙ কি মিলবে?', 'আমরা নিজেদের শোরুমে প্রাকৃতিক আলোয় ছবি তুলি, তাই রঙ প্রায় হুবহু মিলবে। স্ক্রিনভেদে সামান্য পার্থক্য হতে পারে।', 'পণ্য'],
            ['ডেলিভারি কতদিনে পাব?', 'ঢাকার ভেতরে ১–২ দিন, ঢাকার বাইরে ২–৪ কার্যদিবস। অর্ডারের পর আমরা ফোন করে কনফার্ম করি।', 'ডেলিভারি'],
            ['পেমেন্ট কীভাবে করব?', 'ক্যাশ অন ডেলিভারি — পণ্য হাতে পেয়ে দেখে টাকা দিন। চাইলে বিকাশ বা নগদেও আগে পেমেন্ট করা যায়।', 'পেমেন্ট'],
            ['ওড়না কি সাথে পাব?', 'হ্যাঁ, প্রতিটি বোরকার সাথে ম্যাচিং ওড়না (স্কার্ফ) দেওয়া হয়।', 'পণ্য'],
        ];
        $rows = Faq::query()->orderBy('id')->get()->values();
        foreach ($faqs as $i => [$q, $a, $category]) {
            ($rows[$i] ?? new Faq())->fill(['question' => $q, 'answer' => $a, 'category' => $category, 'display_order' => $i + 1, 'is_active' => 'yes'])->save();
        }
        foreach ($rows->slice(count($faqs)) as $old) {
            $old->delete();
        }
    }

    private function blog(): void
    {
        $category = BlogCategory::query()->orderBy('id')->first() ?? BlogCategory::create(['name' => 'বোরকা গাইড', 'sort_order' => 1, 'is_active' => 1]);
        $category->update(['name' => 'বোরকা গাইড']);

        $posts = [
            ['সঠিক বোরকার সাইজ বেছে নেবেন কীভাবে', '<p>বোরকার সাইজ আসলে বোঝায় কাঁধ থেকে পায়ের পাতা পর্যন্ত লম্বা। সোজা হয়ে দাঁড়িয়ে একজনকে দিয়ে মাপিয়ে নিন।</p><p>দুই সাইজের মাঝামাঝি হলে বড়টি নিন, কারণ সামান্য ঢিলা বোরকা বেশি আরামদায়ক। বুকের মাপও মিলিয়ে নিতে ভুলবেন না — প্রতিটি পণ্যের পাতায় সাইজ চার্ট আছে।</p>'],
            ['এমব্রয়ডারি বোরকা যত্নের ৫টি টিপস', '<p>১. ঠান্ডা পানিতে হালকা হাতে ধুয়ে নিন।</p><p>২. এমব্রয়ডারির অংশ ঘষবেন না।</p><p>৩. ছায়ায় শুকান, রোদে নয়।</p><p>৪. উল্টো পিঠে কম তাপে ইস্ত্রি করুন।</p><p>৫. ভাঁজ করার সময় কাজের অংশ ভেতরে রাখুন।</p>'],
            ['ঈদে কোন ধরনের বোরকা বেছে নেবেন', '<p>দিনের অনুষ্ঠানে হালকা রঙের এমব্রয়ডারি বোরকা, আর রাতের দাওয়াতে গাঢ় রঙের কোটি বা গাউন বোরকা বেশি মানায়।</p><p>নতুন কালেকশন থেকে নিজের পছন্দের রং আর কাটটা বেছে নিন।</p>'],
        ];
        $rows = Blog::query()->orderBy('id')->get()->values();
        foreach ($posts as $i => [$title, $content]) {
            $row = $rows[$i] ?? new Blog();
            $row->fill(['title' => $title, 'content' => $content, 'blog_category_id' => $category->id, 'is_published' => 1, 'publish_date' => now()->subDays(3 - $i)->toDateString(), 'status' => 'active'])->save();
        }
    }

    private function testimonials(): void
    {
        $rows = Testimonial::query()->orderBy('id')->get()->values();
        $items = [
            ['রুবিনা আক্তার', 'ঢাকা', 'ছবিতে যেমন দেখেছিলাম হুবহু তেমনই এসেছে। এমব্রয়ডারির কাজ অনেক সুন্দর, কাপড়টাও আরামদায়ক।', 5],
            ['তাসনিম জাহান', 'চট্টগ্রাম', 'সাইজ চার্ট দেখে অর্ডার করেছিলাম, একদম ঠিকঠাক ফিট হয়েছে। দ্রুত ডেলিভারি পেয়েছি।', 5],
            ['সুমাইয়া ইসলাম', 'সিলেট', 'ঈদের জন্য কোটি বোরকা নিয়েছি, সবাই প্রশংসা করেছে। প্যাকেজিংও খুব সুন্দর ছিল।', 5],
            ['নাজমা খাতুন', 'রাজশাহী', 'দ্বিতীয়বার অর্ডার করলাম। কোয়ালিটি আগের মতোই ভালো, দামও ঠিক আছে।', 4],
            ['ফারজানা ইয়াসমিন', 'খুলনা', 'আবায়াটা অফিসে পরার জন্য একদম পারফেক্ট। কাস্টমার সার্ভিসও খুব ভালো।', 5],
        ];
        foreach ($items as $i => [$name, $city, $text, $rating]) {
            ($rows[$i] ?? new Testimonial())->fill([
                'customer_name' => $name, 'customer_image' => 'default.png', 'customer_location' => $city, 'testimonial_text' => $text,
                'rating' => $rating, 'is_featured' => true, 'is_published' => true, 'display_order' => $i + 1,
            ])->save();
        }
    }

    /** The demo reviews now talk about borkas and spread over the first products. */
    private function reviews(array $products): void
    {
        $texts = [
            ['কাপড়ের মান অসাধারণ, এমব্রয়ডারি একদম নিখুঁত।', 5], ['ছবির সাথে হুবহু মিল আছে। সাইজও ঠিকঠাক ফিট করেছে।', 5],
            ['ওড়নাটা সুন্দর, বোরকার সাথে ম্যাচিং। দাম অনুযায়ী ভালো।', 4], ['দুই দিনে ডেলিভারি পেয়েছি। প্যাকেজিং সুন্দর ছিল।', 5],
            ['গরমেও আরামদায়ক, ভারী লাগে না। আবার নেব ইনশাআল্লাহ।', 5], ['রঙটা ছবির চেয়ে একটু গাঢ় মনে হলো, তবে কাজ খুব সুন্দর।', 4],
        ];
        foreach (Review::query()->orderBy('id')->get()->values() as $i => $review) {
            [$text, $rating] = $texts[$i % count($texts)];
            $review->fill(['product_id' => $products[$i % 9]->id, 'review_text' => $text, 'rating' => $rating, 'title' => null])->save();
        }
    }

    /** Demo orders now buy borkas: same orders, new lines and totals. */
    private function orders(array $products): void
    {
        mt_srand(2026);
        $count = count($products);

        foreach (Order::query()->orderBy('id')->get() as $order) {
            OrderItem::query()->where('order_id', $order->id)->get()->each(function (OrderItem $item) use ($products, $count) {
                $product = $products[mt_rand(0, $count - 1)];
                $price   = $product->finalPrice();
                $qty     = mt_rand(1, 10) > 8 ? 2 : 1;
                $item->fill([
                    'product_id' => $product->id, 'product_name' => $product->name, 'quantity' => $qty, 'unit_price' => $price,
                    'total_price' => $price * $qty, 'selected_attributes' => ['Size' => (string) [54, 56, 58][mt_rand(0, 2)]],
                ])->save();
            });

            $subtotal = (float) OrderItem::query()->where('order_id', $order->id)->sum('total_price');
            $order->fill([
                'subtotal' => $subtotal,
                'total_amount' => $subtotal + (float) $order->shipping_charge - (float) $order->discount_amount,
            ])->save();
        }
    }
}
