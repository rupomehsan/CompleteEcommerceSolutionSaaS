<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// The rest of the product fields of docs/Command.txt (clothing measurements, fabric, costing, flags).
// A second file, because product_pro_columns.php has already run on existing databases. All nullable / defaulted.
return new class extends Migration {
    private function cols(): array
    {
        return [
            'store_id' => ['id'],
            'chest' => ['str', 100], 'length' => ['str', 100], 'sleeve' => ['str', 100], 'waist' => ['str', 100], 'size_ratio' => ['str', 100],
            'fabrication' => ['text'], 'fabrication_gsm_ounce' => ['str', 100],
            'average_costing_price' => ['num'],
            'is_product_qty_multiply' => ['bool'], 'is_demo' => ['bool'],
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
                    'text' => $t->text($name)->nullable(),
                    'num'  => $t->decimal($name, 12, 2)->nullable(),
                    'bool' => $t->boolean($name)->default(false),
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
