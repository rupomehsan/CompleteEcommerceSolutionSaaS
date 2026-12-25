<?php

namespace Database\Seeders;

use Illuminate\Database\Eloquent\Model as Eloquent;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Demo data for every module of the Professional package, one shop at a time.
 *
 *   php artisan db:seed --class="Database\Seeders\ProDemoSeeder"          (the demo-pro shop)
 *   SHOP=my-shop php artisan db:seed --class="Database\Seeders\ProDemoSeeder"
 *
 * Reads docs/Command.txt, so a module added there is seeded automatically, in the same
 * (dependency) order. Runs inside the shop: rows get its tenant_id and never touch other shops.
 * Running it again first removes the rows it made earlier in that shop, so it is safe to repeat.
 */
class ProDemoSeeder extends Seeder
{
    private const ROWS = 8;

    /** Real-looking rows for tables where random text would look silly. Other columns are filled by guessing from the column name. */
    private function curated(): array
    {
        $n = fn (array $names, string $col = 'name') => array_map(fn ($v) => [$col => $v], $names);
        return [
            'sims'                => $n(['Grameenphone', 'Robi', 'Banglalink', 'Teletalk', 'Airtel']),
            'storage_types'       => [['ram' => '2 GB', 'rom' => '32 GB'], ['ram' => '4 GB', 'rom' => '64 GB'], ['ram' => '6 GB', 'rom' => '128 GB'], ['ram' => '8 GB', 'rom' => '256 GB'], ['ram' => '12 GB', 'rom' => '512 GB']],
            'device_conditions'   => $n(['Brand new', 'Like new', 'Used - good', 'Used - fair', 'Refurbished']),
            'countries'           => [['name' => 'Bangladesh', 'code' => 'BD'], ['name' => 'India', 'code' => 'IN'], ['name' => 'Pakistan', 'code' => 'PK'], ['name' => 'Nepal', 'code' => 'NP'], ['name' => 'Sri Lanka', 'code' => 'LK'], ['name' => 'United Kingdom', 'code' => 'GB'], ['name' => 'United States', 'code' => 'US']],
            'divisions'           => [['name' => 'Dhaka', 'bn_name' => 'ঢাকা'], ['name' => 'Chattogram', 'bn_name' => 'চট্টগ্রাম'], ['name' => 'Rajshahi', 'bn_name' => 'রাজশাহী'], ['name' => 'Khulna', 'bn_name' => 'খুলনা'], ['name' => 'Barishal', 'bn_name' => 'বরিশাল'], ['name' => 'Sylhet', 'bn_name' => 'সিলেট'], ['name' => 'Rangpur', 'bn_name' => 'রংপুর'], ['name' => 'Mymensingh', 'bn_name' => 'ময়মনসিংহ']],
            'districts'           => [['name' => 'Dhaka', 'bn_name' => 'ঢাকা', 'delivery_charge' => 60], ['name' => 'Gazipur', 'bn_name' => 'গাজীপুর', 'delivery_charge' => 80], ['name' => 'Chattogram', 'bn_name' => 'চট্টগ্রাম', 'delivery_charge' => 100], ['name' => 'Rajshahi', 'bn_name' => 'রাজশাহী', 'delivery_charge' => 110], ['name' => 'Khulna', 'bn_name' => 'খুলনা', 'delivery_charge' => 110], ['name' => 'Sylhet', 'bn_name' => 'সিলেট', 'delivery_charge' => 120]],
            'upazilas'            => [['name' => 'Savar', 'bn_name' => 'সাভার'], ['name' => 'Dhamrai', 'bn_name' => 'ধামরাই'], ['name' => 'Kaliakair', 'bn_name' => 'কালিয়াকৈর'], ['name' => 'Kotwali', 'bn_name' => 'কোতোয়ালী'], ['name' => 'Patenga', 'bn_name' => 'পতেঙ্গা'], ['name' => 'Boalia', 'bn_name' => 'বোয়ালিয়া']],
            'unions'              => [['name' => 'Ashulia', 'bn_name' => 'আশুলিয়া'], ['name' => 'Birulia', 'bn_name' => 'বিরুলিয়া'], ['name' => 'Savar Union', 'bn_name' => 'সাভার ইউনিয়ন'], ['name' => 'Tetuljhora', 'bn_name' => 'তেতুলঝোড়া']],
            'brands'              => [['name' => 'Samsung', 'featured' => 1], ['name' => 'Apple', 'featured' => 1], ['name' => 'Xiaomi', 'featured' => 1], ['name' => 'Walton', 'featured' => 0], ['name' => 'Symphony', 'featured' => 0], ['name' => 'Nike', 'featured' => 1], ['name' => 'Aarong', 'featured' => 0], ['name' => 'Yellow', 'featured' => 0]],
            'flags'               => [['name' => 'New', 'featured' => 1], ['name' => 'Hot deal', 'featured' => 1], ['name' => 'Best seller', 'featured' => 1], ['name' => 'Eid offer', 'featured' => 0], ['name' => 'Limited', 'featured' => 0]],
            'product_models'      => $n(['Galaxy A15', 'iPhone 14', 'Redmi Note 13', 'Primo H10', 'Air Max 90', 'Classic Polo']),
            'units'               => $n(['Piece', 'Kg', 'Litre', 'Box', 'Dozen', 'Pair']),
            'product_warranties'  => $n(['No warranty', '3 months', '6 months', '1 year', '2 years']),
            'taxes'               => [['tax_name' => 'VAT 5%', 'tax' => 5], ['tax_name' => 'VAT 7.5%', 'tax' => 7.5], ['tax_name' => 'VAT 15%', 'tax' => 15], ['tax_name' => 'AIT 3%', 'tax' => 3]],
            'account_types'       => [['name' => 'Asset', 'code' => '1000'], ['name' => 'Liability', 'code' => '2000'], ['name' => 'Equity', 'code' => '3000'], ['name' => 'Income', 'code' => '4000'], ['name' => 'Expense', 'code' => '5000']],
            'account_groups'      => [['name' => 'Cash & bank', 'code' => '1100'], ['name' => 'Receivables', 'code' => '1200'], ['name' => 'Payables', 'code' => '2100'], ['name' => 'Sales', 'code' => '4100'], ['name' => 'Operating expense', 'code' => '5100']],
            'account_subsidiary_ledgers' => [['name' => 'Cash in hand', 'ledger_code' => '1101'], ['name' => 'bKash wallet', 'ledger_code' => '1102'], ['name' => 'City Bank', 'ledger_code' => '1103'], ['name' => 'Accounts receivable', 'ledger_code' => '1201'], ['name' => 'Supplier payable', 'ledger_code' => '2101'], ['name' => 'Product sales', 'ledger_code' => '4101'], ['name' => 'Shop rent', 'ledger_code' => '5101']],
            'payment_types'       => [['payment_type' => 'Cash', 'payment' => 0], ['payment_type' => 'bKash', 'payment' => 1.5], ['payment_type' => 'Nagad', 'payment' => 1.4], ['payment_type' => 'Bank transfer', 'payment' => 0]],
            'expense_categories'  => [['category_name' => 'Shop rent', 'category_code' => 'RENT'], ['category_name' => 'Salary', 'category_code' => 'SAL'], ['category_name' => 'Transport', 'category_code' => 'TRN'], ['category_name' => 'Facebook ads', 'category_code' => 'ADS'], ['category_name' => 'Electricity & internet', 'category_code' => 'UTL']],
            'customer_categories' => [['title' => 'Retail'], ['title' => 'Wholesale'], ['title' => 'VIP'], ['title' => 'Corporate']],
            'customer_source_types' => [['title' => 'Facebook'], ['title' => 'Walk-in'], ['title' => 'Referral'], ['title' => 'Google search'], ['title' => 'WhatsApp']],
            'supplier_source_types' => [['title' => 'Local market'], ['title' => 'Importer'], ['title' => 'Manufacturer'], ['title' => 'Wholesaler']],
            'outlets'             => [['title' => 'Dhanmondi showroom', 'address' => 'House 12, Road 5, Dhanmondi, Dhaka'], ['title' => 'Chattogram branch', 'address' => '45 Agrabad C/A, Chattogram'], ['title' => 'Sylhet branch', 'address' => 'Zindabazar, Sylhet']],
            'product_warehouses'  => [['title' => 'Main warehouse', 'code' => 'WH-01', 'address' => 'Tejgaon I/A, Dhaka'], ['title' => 'Chattogram warehouse', 'code' => 'WH-02', 'address' => 'Kalurghat, Chattogram'], ['title' => 'Returns store', 'code' => 'WH-03', 'address' => 'Mirpur 10, Dhaka']],
            'sms_templates'       => [['title' => 'Order confirmed', 'description' => 'আপনার অর্ডারটি কনফার্ম হয়েছে। ধন্যবাদ!'], ['title' => 'Order shipped', 'description' => 'আপনার পণ্য কুরিয়ারে দেওয়া হয়েছে।'], ['title' => 'Offer', 'description' => 'ঈদ অফারে ২০% ছাড়! আজই অর্ডার করুন।']],
            'email_templates'     => [['title' => 'Welcome', 'type' => 'welcome'], ['title' => 'Order receipt', 'type' => 'order'], ['title' => 'Newsletter', 'type' => 'newsletter']],
            'contact_requests'    => [['name' => 'Rafiq Ahmed', 'company_name' => 'Rafiq Traders', 'message' => 'পাইকারি দামে ১০০ পিস নিতে চাই।'], ['name' => 'Nusrat Jahan', 'company_name' => 'Nusrat Boutique', 'message' => 'আপনাদের ক্যাটালগ পাঠাবেন কি?']],
            'custom_pages'        => [['page_title' => 'Return policy', 'description' => '<p>পণ্য হাতে পাওয়ার ৩ দিনের মধ্যে ফেরত দেওয়া যাবে।</p>'], ['page_title' => 'How to order', 'description' => '<p>পণ্য বেছে নিন, ফর্ম পূরণ করুন, ক্যাশ অন ডেলিভারিতে পেমেন্ট করুন।</p>']],
            'push_notifications'  => [['title' => 'Eid offer is live'], ['title' => 'New arrivals']],
        ];
    }

    /** Columns that point at another table but do not follow the "<table singular>_id" pattern. */
    private const FK = [
        'user_id' => 'users', 'employee_id' => 'users', 'sender_id' => 'users', 'support_taken_by' => 'users', 'buyer_id' => 'users',
        'referrer_id' => 'users', 'delivery_man_id' => 'users', 'processed_by' => 'users', 'reference_by' => 'customers',
        'group_id' => 'account_groups', 'outlet_id' => 'outlets', 'store_id' => 'outlets', 'model_id' => 'product_models',
        'warranty_id' => 'product_warranties', 'template_id' => 'sms_templates', 'supplier_id' => 'product_suppliers',
        'purchase_id' => 'product_purchase_orders', 'acc_transaction_id' => 'account_transactions', 'transaction_id' => 'account_transactions',
        'orderpayment_id' => 'order_payments', 'debit_account_id' => 'account_subsidiary_ledgers', 'credit_account_id' => 'account_subsidiary_ledgers',
        'account_id' => 'account_subsidiary_ledgers', 'customer_src_type_id' => 'customer_source_types', 'commission_id' => 'mlm_commissions',
        'mlm_commission_id' => 'mlm_commissions', 'withdrawal_request_id' => 'mlm_withdrawal_requests', 'product_size_id' => 'attributes',
        'color_id' => 'attribute_options', 'size_id' => 'attribute_options', 'package_product_id' => 'products', 'subcategory_id' => 'product_categories',
        'childcategory_id' => 'product_categories', 'blog_category_id' => 'blog_categories', 'writer_id' => 'blog_writers',
    ];

    /** @var array<string, int[]> ids of the rows already in this shop, per table */
    private array $ids = [];

    public function run(): void
    {
        $tenant = tenant();
        if (!$tenant) {
            $slug = env('SHOP') ?: config('tenancy.demo_shops.pro', 'demo-pro');
            $tenant = \Modules\Management\SaaSManagement\Tenant\Database\Models\Model::where('slug', $slug)->firstOrFail();
            tenancy()->runAs($tenant, fn () => $this->run());
            return;
        }

        $faker = \Faker\Factory::create('en_US');
        mt_srand(2026);
        $plan = $this->plan();
        $this->command?->info("Seeding {$tenant->slug}: " . count($plan) . ' tables');

        Eloquent::unguarded(function () use ($plan, $faker) {
            // 1) clear what an earlier run made (children first)
            foreach (array_reverse($plan) as $t) {
                $t['model']::query()->forceDelete();
            }
            // 2) fill, parents first
            foreach ($plan as $t) {
                $this->fill($t['model'], $t['table'], $faker);
            }
        });
    }

    /** Models from docs/Command.txt, in file order, skipping the commented-out ones. */
    private function plan(): array
    {
        $plan = [];
        foreach (file(base_path('docs/Command.txt'), FILE_IGNORE_NEW_LINES) as $line) {
            if (!preg_match('/^php artisan make:(module|table)\s+(\S+)/', trim($line), $m)) {
                continue;
            }
            $parts = explode('/', $m[2]);
            if ($m[1] === 'module') {
                $class = "Modules\\Management\\{$parts[0]}\\{$parts[1]}\\Database\\Models\\Model";
            } else {
                $class = "Modules\\Management\\{$parts[0]}\\{$parts[1]}\\Database\\Models\\{$parts[2]}Model";
            }
            // Division / district / station are real places (Pro\GeoSeeder), not random demo rows
            if (in_array($parts[1], ['Division', 'District', 'Upazila'], true)) {
                continue;
            }
            if (class_exists($class)) {
                $plan[] = ['model' => $class, 'table' => (new $class)->getTable()];
            }
        }
        return $plan;
    }

    private function fill(string $model, string $table, $faker): void
    {
        $columns = collect(DB::select("show columns from `$table`"))->keyBy('Field');
        $skip = ['id', 'tenant_id', 'creator', 'slug', 'status', 'created_at', 'updated_at', 'deleted_at'];
        $rows = $this->curated()[$table] ?? null;
        $count = $rows ? count($rows) : self::ROWS;

        for ($i = 1; $i <= $count; $i++) {
            $row = $rows[$i - 1] ?? [];
            foreach ($columns as $name => $col) {
                if (in_array($name, $skip, true) || array_key_exists($name, $row)) {
                    continue;
                }
                $v = $this->value($table, $name, $col, $i, $faker);
                if (is_string($v) && preg_match('/varchar\((\d+)\)/i', $col->Type, $len)) {
                    $v = mb_substr($v, 0, (int) $len[1]);
                }
                if (is_array($v) && !(new $model)->hasCast($name)) {
                    $v = json_encode($v);
                }
                $row[$name] = $v;
            }
            $created = $model::create($row);
            $this->ids[$table][] = $created->id;
        }
    }

    private function value(string $table, string $name, object $col, int $i, $faker): mixed
    {
        $type = strtolower($col->Type);
        $nullable = $col->Null === 'YES';
        $n = Str::lower($name);

        if ($n === 'level') return $i % 4 + 1;
        if ($n === 'lat') return '23.' . (7000 + $i * 37);
        if ($n === 'lon') return '90.' . (3000 + $i * 41);
        if ($n === 'expiry_date') return '12/' . (28 + $i % 3);
        if ($n === 'card_no') return '4111' . str_pad((string) (1000 + $i), 12, '0', STR_PAD_LEFT);

        // links to another table
        if (str_ends_with($n, '_by') && !isset(self::FK[$n])) {
            $ids = $this->ids['users'] ?? $this->existing('users');
            return $ids ? $ids[($i - 1) % count($ids)] : null;
        }
        if (preg_match('/status$/', $n) && str_contains($type, 'char')) {
            return ['pending', 'confirmed', 'processing', 'shipped'][$i % 4];
        }
        if ((str_ends_with($n, '_id') || isset(self::FK[$n])) && str_contains($type, 'int')) {
            $target = $this->target($table, $n);
            $ids = $target ? ($this->ids[$target] ?? $this->existing($target)) : [];
            if ($ids) {
                return $ids[($i - 1) % count($ids)];
            }
            return $nullable ? null : 1;
        }

        if (str_starts_with($type, 'enum')) {
            preg_match_all("/'([^']+)'/", $type, $m);
            return $m[1][($i - 1) % count($m[1])];
        }
        if (str_contains($type, 'json')) {
            return [];
        }
        if (str_contains($type, 'tinyint')) {
            return (str_starts_with($n, 'is_') || str_contains($n, 'active') || $n === 'featured') ? ($i % 4 === 0 ? 0 : 1) : ($i % 2);
        }
        if (str_starts_with($type, 'date') && !str_starts_with($type, 'datetime')) {
            return now()->subDays(random_int(1, 60))->toDateString();
        }
        if (str_starts_with($type, 'datetime') || str_starts_with($type, 'timestamp')) {
            return str_contains($n, 'next') || str_contains($n, 'end') ? now()->addDays(random_int(1, 30)) : now()->subDays(random_int(1, 60));
        }

        $text = str_contains($type, 'text');
        $num = preg_match('/int|decimal|double|float/', $type);

        if ($num) {
            if (preg_match('/percent|commission|rate|tax|vat/', $n)) return random_int(2, 15);
            if (preg_match('/price|amount|amt|payment|total|charge|fee|cost|balance|min_|max_|value/', $n)) return random_int(5, 400) * 10;
            if (preg_match('/serial|sort|order$|no$/', $n)) return $i;
            if (preg_match('/port/', $n)) return 587;
            return random_int(1, 100);
        }

        // text columns
        if (str_contains($n, 'email')) return "demo{$i}@example.com";
        if (preg_match('/phone|mobile|contact_number/', $n)) return '017' . random_int(10000000, 99999999);
        if (preg_match('/image|logo|banner|icon|avatar|thumbnail|photo|bg$|background/', $n)) return null ?? '';
        if (preg_match('/url|link|website|video|map|endpoint/', $n)) return "https://example.com/{$table}/{$i}";
        if (preg_match('/password|secret|key|token/', $n)) return "demo-{$n}-{$i}";
        if (str_contains($n, 'host')) return 'smtp.example.com';
        if (preg_match('/^(name|full_name|customer_name|sender_name|mail_from_name)$/', $n) || str_ends_with($n, '_name') && !str_contains($n, 'product')) {
            return $faker->name();
        }
        if (preg_match('/address/', $n)) return $faker->streetAddress() . ', Dhaka';
        if (preg_match('/code|_no$|^no$|reference|ref$|invoice|voucher/', $n)) return (['order_returns' => 'RET', 'order_refunds' => 'RFD', 'order_exchanges' => 'EXC'][$table] ?? strtoupper(implode('', array_map(fn ($w) => $w[0], explode('_', $table))))) . '-' . str_pad((string) (1000 + $i), 5, '0', STR_PAD_LEFT);
        if (preg_match('/note|message|comment|remark|description|content|detail|bio|policy|terms|specification/', $n) || $text) {
            return $faker->sentence(10);
        }
        if (preg_match('/title|heading|subject|question|header/', $n)) return Str::title($faker->words(3, true));
        return Str::title(str_replace('_', ' ', Str::singular($table))) . ' ' . $i;
    }

    private function target(string $table, string $col): ?string
    {
        if ($col === 'category_id') {
            return $table === 'expenses' ? 'expense_categories' : 'product_categories';
        }
        if (isset(self::FK[$col])) {
            return self::FK[$col];
        }
        $guess = Str::plural(substr($col, 0, -3));
        return \Illuminate\Support\Facades\Schema::hasTable($guess) ? $guess : null;
    }

    /** Ids of rows that were seeded by other seeders (users, customers, products, orders …) */
    private function existing(string $table): array
    {
        if (!\Illuminate\Support\Facades\Schema::hasTable($table) || !\Illuminate\Support\Facades\Schema::hasColumn($table, 'tenant_id')) {
            return $this->ids[$table] = [];
        }
        return $this->ids[$table] = DB::table($table)->where('tenant_id', tenancy()->id())->limit(50)->pluck('id')->all();
    }
}
