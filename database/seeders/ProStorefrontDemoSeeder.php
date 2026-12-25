<?php

namespace Database\Seeders;

use App\Jobs\ProvisionTenantContent;
use Illuminate\Database\Seeder;

/**
 * What the business storefront reads, for the Professional demo shop:
 *  - Site Settings: announcement bar, WhatsApp, social links, courier partners, brand colour
 *  - product details: short description, tags, weight, specification, size chart, warranty
 *
 * Runs inside the shop, so the values belong to that shop only:
 *   php artisan db:seed --class="Database\Seeders\ProStorefrontDemoSeeder"
 */
class ProStorefrontDemoSeeder extends Seeder
{
    public function run(): void
    {
        foreach (self::values() as $key => $value) {
            ProvisionTenantContent::setSetting($key, $value);
        }

        self::enrichProducts();
    }

    /** @return array<string, string> */
    public static function values(): array
    {
        return [
            // Several announcements are separated with |
            'marquee'          => 'ঈদ অফার চলছে — নির্বাচিত পণ্যে ১০% পর্যন্ত ছাড় | সারা দেশে ক্যাশ অন ডেলিভারি | ৩০০০ টাকার উপরে অর্ডারে ফ্রি ডেলিভারি',
            'phone_numbers'    => '01700-000000',
            'whatsapp'         => '8801700000000',
            'email'            => 'info@example.com',
            'address'          => 'House 12, Road 5, Dhanmondi, Dhaka-1205',
            'slogan'           => 'মানসম্মত পণ্য, সাশ্রয়ী দাম, দ্রুত ডেলিভারি — সারা বাংলাদেশে।',
            'opening_time'     => '10:00 AM',
            'closing_time'     => '10:00 PM',
            'facebook'         => 'https://facebook.com/',
            'instagram'        => 'https://instagram.com/',
            'youtube'          => 'https://youtube.com/',
            'courier_partners' => 'Pathao, Steadfast, RedX, Sundarban',
            'brand_color'      => '#8a1538',
        ];
    }

    /**
     * Fills the Professional product fields of the demo products. Only fields the shop has left
     * empty are written, so anything the owner typed is kept.
     */
    public static function enrichProducts(): int
    {
        $model = \Modules\Management\ProductManagement\Product\Database\Models\Model::class;
        $done  = 0;

        foreach (self::productDetails() as $name => $details) {
            $product = $model::query()->where('name', $name)->first();
            if (!$product) {
                continue;
            }

            $fill = [];
            foreach ($details as $column => $value) {
                if (blank($product->getRawOriginal($column))) {
                    $fill[$column] = $value;
                }
            }

            if ($fill) {
                $product->forceFill($fill)->saveQuietly();
                $done++;
            }
        }

        return $done;
    }

    /** @param array<int, array{0: string, 1: string}> $rows */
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

    private static function warranty(string $period): string
    {
        return "<ul><li>{$period}।</li><li>পণ্য হাতে পাওয়ার ৩ দিনের মধ্যে ত্রুটি থাকলে বদলে দেওয়া হবে।</li><li>অব্যবহৃত ও অক্ষত অবস্থায় ফেরত নেওয়া হয়; ফেরতের কুরিয়ার খরচ আমরা বহন করি।</li></ul>";
    }

    /** @return array<string, array<string, mixed>> */
    public static function productDetails(): array
    {
        $top = self::table([['S', '38', '26'], ['M', '40', '27'], ['L', '42', '28'], ['XL', '44', '29']], ['সাইজ', 'বুক (ইঞ্চি)', 'লম্বা (ইঞ্চি)']);
        $jeans = self::table([['30', '30', '40'], ['32', '32', '41'], ['34', '34', '41'], ['36', '36', '42']], ['সাইজ', 'কোমর (ইঞ্চি)', 'লম্বা (ইঞ্চি)']);
        $care = 'ঠান্ডা পানিতে ধুয়ে ছায়ায় শুকান';

        return [
            'Premium Cotton T-Shirt' => [
                'short_description' => '১০০% কটন, নরম ও আরামদায়ক — সারাদিন পরার মতো।',
                'tags' => ['কটন', 'ক্যাজুয়াল', 'টি-শার্ট'], 'weight' => '0.25',
                'specification' => self::table([['ফ্যাব্রিক', '১০০% কটন (সিঙ্গেল জার্সি)'], ['ফিট', 'রেগুলার ফিট'], ['কলার', 'রাউন্ড নেক'], ['ধোয়ার নিয়ম', $care]]),
                'size_chart' => $top, 'warranty_policy' => self::warranty('সেলাই ও রঙের ত্রুটিতে ৭ দিনের গ্যারান্টি'),
            ],
            'Slim Fit Denim Jeans' => [
                'short_description' => 'স্ট্রেচ ডেনিম, স্লিম ফিট — অফিস ও আউটিং দুই কাজেই মানানসই।',
                'tags' => ['ডেনিম', 'জিন্স', 'স্লিম ফিট'], 'weight' => '0.6',
                'specification' => self::table([['ফ্যাব্রিক', 'স্ট্রেচ ডেনিম (৯৮% কটন, ২% ইলাস্টেন)'], ['ফিট', 'স্লিম ফিট'], ['রাইজ', 'মিড রাইজ'], ['ধোয়ার নিয়ম', 'উল্টো করে ঠান্ডা পানিতে ধুয়ে নিন']]),
                'size_chart' => $jeans, 'warranty_policy' => self::warranty('সেলাইয়ের ত্রুটিতে ৭ দিনের গ্যারান্টি'),
            ],
            'Casual Cotton Hoodie' => [
                'short_description' => 'মোটা ফ্লিস কটন, শীতের দিনে আরামদায়ক উষ্ণতা।',
                'tags' => ['হুডি', 'শীতের পোশাক', 'কটন'], 'weight' => '0.5',
                'specification' => self::table([['ফ্যাব্রিক', 'কটন ফ্লিস (৩০০ GSM)'], ['ফিট', 'রিলাক্সড ফিট'], ['পকেট', 'সামনে ক্যাঙ্গারু পকেট'], ['ধোয়ার নিয়ম', $care]]),
                'size_chart' => $top, 'warranty_policy' => self::warranty('সেলাই ও জিপারের ত্রুটিতে ৭ দিনের গ্যারান্টি'),
            ],
            'Wireless Bluetooth Headphones' => [
                'short_description' => 'ব্লুটুথ ৫.৩, ৩০ ঘণ্টা ব্যাকআপ আর গভীর বেস।',
                'tags' => ['হেডফোন', 'ওয়্যারলেস', 'ব্লুটুথ'], 'weight' => '0.3',
                'specification' => self::table([['কানেক্টিভিটি', 'ব্লুটুথ ৫.৩'], ['ব্যাটারি', '৩০ ঘণ্টা পর্যন্ত'], ['চার্জিং', 'টাইপ-সি (২ ঘণ্টায় ফুল)'], ['নয়েজ ক্যান্সেলেশন', 'হ্যাঁ']]),
                'warranty_policy' => self::warranty('৬ মাসের সার্ভিস ওয়ারেন্টি'),
            ],
            'Smartphone Pro Max' => [
                'short_description' => '৬.৭" AMOLED ডিসপ্লে, ৫০MP ক্যামেরা আর ৫০০০ mAh ব্যাটারি।',
                'tags' => ['স্মার্টফোন', 'মোবাইল', '৫জি'], 'weight' => '0.22',
                'specification' => self::table([['ডিসপ্লে', '৬.৭ ইঞ্চি AMOLED, ১২০Hz'], ['র‍্যাম / স্টোরেজ', '৮ GB / ২৫৬ GB'], ['ক্যামেরা', '৫০MP + ১২MP, সামনে ১৬MP'], ['ব্যাটারি', '৫০০০ mAh, ৬৫W ফাস্ট চার্জ']]),
                'warranty_policy' => self::warranty('১ বছরের অফিসিয়াল ওয়ারেন্টি'),
            ],
            'Smart Watch Series 5' => [
                'short_description' => 'হার্ট রেট, স্লিপ ট্র্যাকিং আর ৭ দিনের ব্যাটারি লাইফ।',
                'tags' => ['স্মার্ট ওয়াচ', 'ফিটনেস'], 'weight' => '0.08',
                'specification' => self::table([['ডিসপ্লে', '১.৮ ইঞ্চি টাচ'], ['ব্যাটারি', '৭ দিন পর্যন্ত'], ['পানি প্রতিরোধ', 'IP68'], ['সেন্সর', 'হার্ট রেট, SpO2, স্লিপ ট্র্যাকার']]),
                'warranty_policy' => self::warranty('৬ মাসের সার্ভিস ওয়ারেন্টি'),
            ],
            'Genuine Leather Wallet' => [
                'short_description' => 'আসল চামড়ার স্লিম ওয়ালেট, ৮টি কার্ড স্লটসহ।',
                'tags' => ['ওয়ালেট', 'চামড়া', 'গিফট'], 'weight' => '0.1',
                'specification' => self::table([['উপাদান', 'আসল গরুর চামড়া'], ['কার্ড স্লট', '৮টি'], ['নোট কম্পার্টমেন্ট', '২টি'], ['রং', 'ব্রাউন / ব্ল্যাক']]),
                'warranty_policy' => self::warranty('সেলাইয়ের ত্রুটিতে ৩০ দিনের গ্যারান্টি'),
            ],
            'Canvas Backpack 30L' => [
                'short_description' => '৩০ লিটার, ১৫.৬" ল্যাপটপ রাখা যায় — অফিস ও ভ্রমণ দুই কাজেই।',
                'tags' => ['ব্যাকপ্যাক', 'ক্যানভাস', 'ট্রাভেল'], 'weight' => '0.7',
                'specification' => self::table([['ধারণক্ষমতা', '৩০ লিটার'], ['উপাদান', 'ওয়াটার-রেজিস্ট্যান্ট ক্যানভাস'], ['ল্যাপটপ স্লট', '১৫.৬ ইঞ্চি পর্যন্ত'], ['চেইন', 'YKK']]),
                'warranty_policy' => self::warranty('চেইন ও সেলাইয়ে ৬ মাসের গ্যারান্টি'),
            ],
            'Polarized Sunglasses' => [
                'short_description' => 'পোলারাইজড লেন্স, UV400 সুরক্ষা — রোদে চোখের আরাম।',
                'tags' => ['সানগ্লাস', 'পোলারাইজড'], 'weight' => '0.05',
                'specification' => self::table([['লেন্স', 'পোলারাইজড, UV400'], ['ফ্রেম', 'হালকা TR90'], ['কভার', 'হার্ড কেস ও কাপড় সাথে']]),
                'warranty_policy' => self::warranty('ফ্রেমে ৩০ দিনের গ্যারান্টি'),
            ],
            'Stainless Steel Water Bottle 1L' => [
                'short_description' => 'ডাবল ওয়াল স্টিল — ঠান্ডা ২৪ ঘণ্টা, গরম ১২ ঘণ্টা।',
                'tags' => ['পানির বোতল', 'স্টেইনলেস স্টিল'], 'weight' => '0.4',
                'specification' => self::table([['ধারণক্ষমতা', '১ লিটার'], ['উপাদান', 'ফুড-গ্রেড স্টেইনলেস স্টিল ৩০৪'], ['BPA', 'ফ্রি'], ['ঠান্ডা / গরম ধরে রাখে', '২৪ ঘণ্টা / ১২ ঘণ্টা']]),
                'warranty_policy' => self::warranty('লিকেজে ৩ মাসের গ্যারান্টি'),
            ],
            'Anti-Slip Yoga Mat' => [
                'short_description' => '৬ মিমি মোটা, পিছলে যায় না — ঘরে বা জিমে সমান আরামদায়ক।',
                'tags' => ['যোগব্যায়াম', 'ফিটনেস', 'ম্যাট'], 'weight' => '1.1',
                'specification' => self::table([['সাইজ', '১৮৩ × ৬১ সেমি'], ['পুরুত্ব', '৬ মিমি'], ['উপাদান', 'TPE (পরিবেশবান্ধব)'], ['সাথে', 'ক্যারি স্ট্র্যাপ']]),
                'warranty_policy' => self::warranty('ছিঁড়ে গেলে ৭ দিনের মধ্যে বদল'),
            ],
            'Ceramic Coffee Mug Set (2-piece)' => [
                'short_description' => '২টি সিরামিক মগ, প্রতিটি ৩৫০ মিলি — উপহারের জন্য সুন্দর বক্স।',
                'tags' => ['মগ', 'সিরামিক', 'গিফট সেট'], 'weight' => '0.8',
                'specification' => self::table([['সেটে', '২টি মগ'], ['ধারণক্ষমতা', 'প্রতিটি ৩৫০ মিলি'], ['উপাদান', 'সিরামিক'], ['মাইক্রোওয়েভ / ডিশওয়াশার', 'নিরাপদ']]),
                'warranty_policy' => self::warranty('ভাঙা অবস্থায় পেলে ৩ দিনের মধ্যে বদল'),
            ],
            'Pepperoni Pizza' => [
                'short_description' => 'পেপারনি, মোজারেলা চিজ আর ঘরে তৈরি সসের ১০ ইঞ্চি পিৎজা।',
                'tags' => ['পিৎজা', 'ফাস্ট ফুড'], 'weight' => '500 গ্রাম',
                'specification' => self::table([['আকার', '১০ ইঞ্চি'], ['উপকরণ', 'পেপারনি, মোজারেলা চিজ, টমেটো সস'], ['প্রস্তুতির সময়', '২৫–৩০ মিনিট']]),
            ],
            'Margherita Pizza' => [
                'short_description' => 'টমেটো, মোজারেলা আর তাজা বেসিলের ক্লাসিক পিৎজা।',
                'tags' => ['পিৎজা', 'ভেজ'], 'weight' => '450 গ্রাম',
                'specification' => self::table([['আকার', '১০ ইঞ্চি'], ['উপকরণ', 'টমেটো সস, মোজারেলা চিজ, বেসিল'], ['প্রস্তুতির সময়', '২৫–৩০ মিনিট']]),
            ],
            'Classic Beef Burger' => [
                'short_description' => 'জুসি বিফ প্যাটি, চিজ আর তাজা সবজির ক্লাসিক বার্গার।',
                'tags' => ['বার্গার', 'ফাস্ট ফুড'], 'weight' => '280 গ্রাম',
                'specification' => self::table([['প্যাটি', '১৫০ গ্রাম বিফ'], ['উপকরণ', 'চিজ স্লাইস, লেটুস, টমেটো, বিশেষ সস'], ['প্রস্তুতির সময়', '১৫–২০ মিনিট']]),
            ],
        ];
    }
}
