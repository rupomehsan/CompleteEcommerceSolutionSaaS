<?php

namespace Tests\Feature\Saas;

use Modules\Management\BlogManagement\BlogTag\Database\Models\Model as BlogTag;
use Modules\Management\CMSManagement\VideoBottomText\Database\Models\Model as VideoBottomText;
use Modules\Management\FAQManagement\FAQ\Database\Models\Model as Faq;
use Tests\TenancyTestCase;

/**
 * Laravel's bulk forceDelete() and truncate() skip global scopes. TenantBuilder
 * keeps them inside the current shop; these tests fail without it.
 */
class PermanentDeleteIsolationTest extends TenancyTestCase
{
    private function faqIn($tenant, string $question = 'Q'): Faq
    {
        return tenancy()->runAs($tenant, fn () => Faq::create(['question' => $question, 'answer' => 'A']));
    }

    public function test_bulk_destroy_api_cannot_delete_another_shops_rows(): void
    {
        $a = $this->makeTenant('shop-a');
        $b = $this->makeTenant('shop-b');
        $this->makeStaff($a, ['f-a-q-delete']);
        $mine = $this->faqIn($a);
        $theirs = $this->faqIn($b);

        $this->withToken($this->loginToken($a, 'staff@shop.test'))
            ->postJson($this->shopUrl($a, 'api/v1/f-a-qs/bulk-action'), ['action' => 'destroy', 'ids' => [$mine->id, $theirs->id]])
            ->assertOk();

        $this->assertDatabaseMissing('f_a_qs', ['id' => $mine->id]);
        $this->assertDatabaseHas('f_a_qs', ['id' => $theirs->id, 'tenant_id' => $b->id]);
    }

    public function test_bulk_force_delete_also_removes_trashed_rows_of_the_shop(): void
    {
        $a = $this->makeTenant('shop-a');
        $faq = $this->faqIn($a);

        tenancy()->runAs($a, function () use ($faq) {
            $faq->delete();
            Faq::whereIn('id', [$faq->id])->forceDelete();
        });

        $this->assertDatabaseMissing('f_a_qs', ['id' => $faq->id]);
    }

    public function test_truncate_empties_only_the_current_shop(): void
    {
        $a = $this->makeTenant('shop-a');
        $b = $this->makeTenant('shop-b');
        tenancy()->runAs($a, fn () => BlogTag::create(['name' => 'a']));
        tenancy()->runAs($b, fn () => BlogTag::create(['name' => 'b']));

        tenancy()->runAs($a, fn () => BlogTag::truncate());

        $this->assertDatabaseMissing('blog_tags', ['tenant_id' => $a->id]);
        $this->assertDatabaseHas('blog_tags', ['tenant_id' => $b->id, 'name' => 'b']);
    }

    public function test_nothing_is_deleted_without_a_current_shop(): void
    {
        $faq = $this->faqIn($this->makeTenant('shop-a'));

        Faq::whereIn('id', [$faq->id])->forceDelete();
        Faq::truncate();

        $this->assertDatabaseHas('f_a_qs', ['id' => $faq->id]);
    }

    public function test_landing_sections_need_a_permission_to_edit(): void
    {
        $a = $this->makeTenant('shop-a');
        $this->makeStaff($a, ['dashboard-view']);
        $row = tenancy()->runAs($a, fn () => VideoBottomText::create(['status' => 'active']));

        // Landing sections belong to Basic
        config(['packages.default' => 'basic']);

        $this->withToken($this->loginToken($a, 'staff@shop.test'))
            ->postJson($this->shopUrl($a, 'api/v1/video-bottom-texts/destroy/' . $row->slug))
            ->assertStatus(403);

        $this->assertDatabaseHas('video_bottom_texts', ['id' => $row->id]);
    }
}
