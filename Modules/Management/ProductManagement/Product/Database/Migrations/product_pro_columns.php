<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Professional-package columns from docs/Command.txt. Every column is nullable, so Basic/Medium shops are not affected.
// Named without a date so it sorts after the (undated) create_products_table.php.
return new class extends Migration {
    private function cols(): array
    {
        return [
            'brand_id' => ['id'], 'model_id' => ['id'], 'unit_id' => ['id'], 'warranty_id' => ['id'], 'flag_id' => ['id'],
            'subcategory_id' => ['id'], 'childcategory_id' => ['id'],
            'product_type' => ['str', 100], 'code' => ['str', 100], 'contact_number' => ['str', 60], 'weight' => ['str', 100],
            'short_description' => ['text'], 'size_chart' => ['text'], 'specification' => ['text'], 'warranty_policy' => ['text'],
            'avg_cost_price' => ['num'], 'last_purchase_price' => ['num'], 'low_stock' => ['int'], 'reward_points' => ['int'],
            'tags' => ['json'], 'video_url' => ['str'], 'has_variant' => ['bool'], 'is_package' => ['bool'],
            'meta_title' => ['str'], 'meta_keywords' => ['str'], 'meta_description' => ['text'],
        ];
    }

    public function up(): void
    {
        foreach ($this->cols() as $name => $def) {
            if (Schema::hasColumn('products', $name)) {
                continue;
            }
            Schema::table('products', function (Blueprint $t) use ($name, $def) {
                match ($def[0]) {
                    'id'   => $t->unsignedBigInteger($name)->nullable(),
                    'str'  => $t->string($name, $def[1] ?? 255)->nullable(),
                    'text' => $t->longText($name)->nullable(),
                    'num'  => $t->decimal($name, 12, 2)->nullable(),
                    'int'  => $t->integer($name)->nullable(),
                    'bool' => $t->boolean($name)->default(false),
                    'json' => $t->json($name)->nullable(),
                    'dt'   => $t->dateTime($name)->nullable(),
                };
            });
        }
    }

    public function down(): void
    {
        foreach (array_keys($this->cols()) as $name) {
            if (Schema::hasColumn('products', $name)) {
                Schema::table('products', fn (Blueprint $t) => $t->dropColumn($name));
            }
        }
    }
};
