<?php

namespace Tests\Feature\Saas;

use App\Tenancy\Concerns\BelongsToTenant;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Modules\Management\SaaSManagement\Tenant\Database\Models\Model as Tenant;
use Tests\TenancyTestCase;

/**
 * F9.1 — automatic coverage: EVERY model that uses BelongsToTenant is checked,
 * so a module added later is tested without writing a new test.
 */
class AllModelsIsolationTest extends TenancyTestCase
{
    /** @return array<string, class-string> */
    private function tenantModels(): array
    {
        $models = [];
        foreach (glob(base_path('Modules/Management/*/*/Database/Models/*.php')) as $file) {
            $class = 'Modules\\' . str_replace(['/', '.php'], ['\\', ''], substr($file, strlen(base_path('Modules/'))));
            if (class_exists($class) && in_array(BelongsToTenant::class, class_uses_recursive($class), true)) {
                $models[$class] = $class;
            }
        }

        return $models;
    }

    public function test_every_tenant_model_is_isolated(): void
    {
        $a = Tenant::factory()->create(['slug' => 'iso-all-a']);
        $b = Tenant::factory()->create(['slug' => 'iso-all-b']);
        $checked = [];

        foreach ($this->tenantModels() as $class) {
            $model = new $class();
            $table = $model->getTable();

            // a raw row for shop A (bypassing the model on purpose)
            $row = ['tenant_id' => $a->id];
            foreach (['created_at', 'updated_at'] as $ts) {
                if (Schema::hasColumn($table, $ts)) {
                    $row[$ts] = now();
                }
            }
            $id = DB::table($table)->insertGetId($row);

            $query = fn () => method_exists($model, 'bootSoftDeletes') ? $class::withTrashed() : $class::query();

            $this->assertTrue(tenancy()->runAs($a, fn () => $query()->whereKey($id)->exists()), "$class: visible in its own shop");
            $this->assertFalse(tenancy()->runAs($b, fn () => $query()->whereKey($id)->exists()), "$class: LEAKS into another shop");
            $this->assertFalse($query()->whereKey($id)->exists(), "$class: visible without a shop (not fail-closed)");
            $this->assertTrue(tenancy()->runCentral(fn () => $query()->whereKey($id)->exists()), "$class: hidden from the platform admin");

            // updates and deletes from another shop cannot touch the row
            tenancy()->runAs($b, fn () => $query()->whereKey($id)->delete());
            $this->assertTrue(DB::table($table)->where('id', $id)->exists(), "$class: deletable from another shop");

            $checked[] = $class;
        }

        $this->assertGreaterThanOrEqual(23, count($checked), 'all tenant models were checked');
    }
}
