<?php

namespace Tests\Feature\Saas;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Modules\Management\CMSManagement\HeroSection\Database\Models\Model as Hero;
use Tests\TenancyTestCase;

/** F2.4 — per-shop upload folders and homepage cache. */
class UploadAndCacheTest extends TenancyTestCase
{
    public function test_upload_path_is_nested_under_the_shop(): void
    {
        $a = $this->makeTenant('up-a');

        $this->assertSame('uploads/CMSManagement/Banner', tenant_upload_path('uploads/CMSManagement/Banner'));

        tenancy()->runAs($a, function () use ($a) {
            $this->assertSame("uploads/tenants/{$a->id}/CMSManagement/Banner", tenant_upload_path('uploads/CMSManagement/Banner'));
            $this->assertSame("uploads/tenants/{$a->id}", tenant_upload_path('uploads'));
            $this->assertSame("uploads/tenants/{$a->id}/x", tenant_upload_path("uploads/tenants/{$a->id}/x"));
        });
    }

    public function test_uploader_stores_files_in_the_shop_folder(): void
    {
        $a = $this->makeTenant('up-b');
        $file = UploadedFile::fake()->create('doc.pdf', 1, 'application/pdf');

        $path = tenancy()->runAs($a, fn () => uploader($file, 'uploads/SaasTest'));

        try {
            $this->assertStringStartsWith("uploads/tenants/{$a->id}/SaasTest/", $path);
            $this->assertStringNotContainsString('//', $path);
            $this->assertFileExists(public_path($path));
        } finally {
            File::deleteDirectory(public_path("uploads/tenants/{$a->id}"));
        }
    }

    /**
     * This storefront reads live (uncached) endpoints. An admin write in shop A
     * shows up at once in A and never touches shop B.
     */
    public function test_admin_write_changes_only_its_own_shop_storefront(): void
    {
        $a = $this->makeTenant('cache-a');
        $b = $this->makeTenant('cache-b');
        $this->makeOwner($a);
        $hero = tenancy()->runAs($a, fn () => Hero::create(['heading' => 'Old A', 'status' => 'active']));
        tenancy()->runAs($b, fn () => Hero::create(['heading' => 'Hero B', 'status' => 'active']));

        $this->getJson($this->shopUrl($a, 'api/v1/hero-sections?status=active'))->assertSee('Old A')->assertDontSee('Hero B');

        // an admin write through the API (toggle to inactive) in shop A
        $token = $this->loginToken($a);
        $this->withToken($token)->postJson($this->shopUrl($a, 'api/v1/hero-sections/update-status'), ['slug' => $hero->fresh()->slug])
            ->assertSuccessful();

        $this->assertSame('inactive', tenancy()->runAs($a, fn () => Hero::whereKey($hero->id)->value('status')));
        $this->freshAuth()->withToken('')->getJson($this->shopUrl($a, 'api/v1/hero-sections?status=active'))->assertDontSee('Old A');
        $this->getJson($this->shopUrl($b, 'api/v1/hero-sections?status=active'))->assertSee('Hero B');
    }
}
