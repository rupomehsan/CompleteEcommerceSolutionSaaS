<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Professional-package columns from docs/Command.txt. Every column is nullable, so Basic/Medium shops are not affected.
// Named without a date so it sorts after the (undated) create_orders_table.php.
return new class extends Migration {
    private function cols(): array
    {
        return [
            'outlet_id' => ['id'], 'customer_src_type_id' => ['id'], 'delivery_method' => ['str', 50], 'trx_id' => ['str'],
            'vat' => ['num'], 'tax' => ['num'], 'round_off' => ['num'], 'invoice_no' => ['str', 100], 'invoice_date' => ['dt'],
            'order_from' => ['str', 30], 'reference_code' => ['str', 100],
        ];
    }

    public function up(): void
    {
        foreach ($this->cols() as $name => $def) {
            if (Schema::hasColumn('orders', $name)) {
                continue;
            }
            Schema::table('orders', function (Blueprint $t) use ($name, $def) {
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
            if (Schema::hasColumn('orders', $name)) {
                Schema::table('orders', fn (Blueprint $t) => $t->dropColumn($name));
            }
        }
    }
};
