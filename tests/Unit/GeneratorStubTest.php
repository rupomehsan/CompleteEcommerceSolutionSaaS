<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

/** F2.5 — make:module / make:table generate tenant-aware code. */
class GeneratorStubTest extends TestCase
{
    public function test_migration_gets_tenant_id_unless_central(): void
    {
        $migration = Migration('TestManagement/Demo', []);

        $this->assertStringContainsString("unsignedBigInteger('tenant_id')", tenancyMigrationStub($migration));
        $this->assertStringNotContainsString('tenant_id', tenancyMigrationStub($migration, true));
        $this->assertSame(1, substr_count(tenancyMigrationStub(tenancyMigrationStub($migration)), "'tenant_id'"), 'idempotent');
    }

    public function test_model_gets_trait_unless_central(): void
    {
        $model = Model('TestManagement/Demo', 'Demo');

        $this->assertStringContainsString('BelongsToTenant', tenancyModelStub($model));
        $this->assertStringNotContainsString('BelongsToTenant', tenancyModelStub($model, true));
        $this->assertStringContainsString('BelongsToTenant', tenancyModelStub(TableModel('TestManagement/Demo', 'Demo')));
    }
}
