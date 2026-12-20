<?php

namespace Tests\Feature;

use App\Support\CurrentPackage;
use Modules\Management\UserManagement\User\Database\Models\Model as User;
use Tests\TestCase;

/**
 * Packages (config/packages.php): which modules each package opens, how the
 * current package is chosen, and that the API refuses closed modules.
 *
 * No database: the locked-module check runs before any role query, and these
 * tests never use RefreshDatabase.
 */
class PackageSwitchTest extends TestCase
{
    private function previewAs(?string $package, string $env = 'local', bool $switcher = true): void
    {
        $this->app['env'] = $env;
        config(['packages.switcher' => $switcher, 'packages.default' => 'pro']);

        if ($package !== null) {
            request()->headers->set(CurrentPackage::PREVIEW_HEADER, $package);
        } else {
            request()->headers->remove(CurrentPackage::PREVIEW_HEADER);
        }
    }

    public function test_module_key_comes_from_the_permission_slug(): void
    {
        $this->assertSame('blog-category', CurrentPackage::moduleOf('blog-category-view'));
        $this->assertSame('f-a-q', CurrentPackage::moduleOf('f-a-q-edit'));
        $this->assertSame('role', CurrentPackage::moduleOf('role-permission-manage'));
        $this->assertSame('blog', CurrentPackage::moduleOf('blog-publish'));
    }

    public function test_basic_opens_common_modules_and_landing_sections_only(): void
    {
        foreach (['dashboard-view', 'user-view', 'role-permission-manage', 'product-edit', 'order-view', 'combo-price-view'] as $slug) {
            $this->assertTrue(CurrentPackage::allows($slug, 'basic'), "basic should allow $slug");
        }
        foreach (['blog-view', 'blog-category-view', 'product-category-view', 'brand-view'] as $slug) {
            $this->assertFalse(CurrentPackage::allows($slug, 'basic'), "basic should block $slug");
        }
    }

    public function test_medium_adds_categories_and_attributes_but_not_landing_sections(): void
    {
        $this->assertTrue(CurrentPackage::allows('product-category-view', 'medium'));
        $this->assertTrue(CurrentPackage::allows('attribute-create', 'medium'));
        $this->assertFalse(CurrentPackage::allows('combo-price-view', 'medium'));
        $this->assertFalse(CurrentPackage::allows('blog-view', 'medium'));
    }

    public function test_professional_opens_every_module_except_landing_sections(): void
    {
        $this->assertTrue(CurrentPackage::allows('blog-view', 'pro'));
        $this->assertTrue(CurrentPackage::allows('some-future-module-view', 'pro'));   // new modules: Professional only
        $this->assertFalse(CurrentPackage::allows('some-future-module-view', 'basic'));
        $this->assertFalse(CurrentPackage::allows('combo-price-view', 'pro'));
    }

    public function test_header_select_decides_the_package_in_local_development(): void
    {
        $this->previewAs('basic');
        $this->assertSame('basic', CurrentPackage::key());
        $this->assertTrue(CurrentPackage::forFrontend()['switcher']);

        $this->previewAs('not-a-package');
        $this->assertSame('pro', CurrentPackage::key());
    }

    public function test_preview_header_is_ignored_outside_local_or_when_switcher_is_off(): void
    {
        $this->previewAs('basic', 'production');
        $this->assertSame('pro', CurrentPackage::key());
        $this->assertFalse(CurrentPackage::forFrontend()['switcher']);

        $this->previewAs('basic', 'local', false);
        $this->assertSame('pro', CurrentPackage::key());
    }

    public function test_api_refuses_a_module_closed_in_the_package(): void
    {
        $this->app['env'] = 'local';
        config(['packages.switcher' => true]);

        $user = new User();
        $user->id = 1;

        $this->actingAs($user, 'api')
            ->withHeaders([CurrentPackage::PREVIEW_HEADER => 'basic'])
            ->getJson('/api/v1/blogs')
            ->assertStatus(403)
            ->assertJson(['code' => 'package_locked', 'package' => 'basic']);
    }
}
