<?php

namespace Tests\Feature\Saas;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Modules\Management\SettingManagement\WebsiteSettings\Database\Models\Model as SettingTitle;
use Tests\TenancyTestCase;

/** The Site Settings form posts every field at once: saving must not damage the fields the owner did not touch. */
class SiteSettingsSaveTest extends TenancyTestCase
{
    public function test_saving_keeps_an_untouched_logo_and_clears_a_text_field_that_was_emptied(): void
    {
        $shop = $this->makeTenant('settings-a');
        $this->makeOwner($shop);

        try {
            $this->saveTwice($shop);
        } finally {
            File::deleteDirectory(public_path("uploads/tenants/{$shop->id}"));   // the logo this test uploaded
        }
    }

    private function saveTwice($shop): void
    {
        $token = $this->loginToken($shop);
        $url = $this->shopUrl($shop, 'api/v1/website-settings/store');

        // 1) first save: text, colour and a logo file
        $this->freshAuth()->withToken($token)->post($url, [
            'marquee'      => 'Eid sale | Free delivery',
            'brand_color'  => '#0f766e',
            'header_logo'  => UploadedFile::fake()->image('logo.png', 80, 80),
        ], ['Accept' => 'application/json'])->assertOk();

        $value = fn (string $title) => tenancy()->runAs($shop, fn () => SettingTitle::where('title', $title)->first()?->setting_values()->first()?->value);
        $logo = $value('header_logo');
        $this->assertStringContainsString('/settings/', (string) $logo);
        $this->assertSame('#0f766e', $value('brand_color'));

        // 2) second save, as the browser sends it: the logo input was not touched (an empty file part),
        //    the marquee box was emptied (an empty string, which Laravel turns into null)
        $noFile = ['name' => '', 'type' => '', 'tmp_name' => '', 'error' => UPLOAD_ERR_NO_FILE, 'size' => 0];
        $this->freshAuth()->call('POST', $url, ['marquee' => '', 'brand_color' => '#8a1538'], [], ['header_logo' => $noFile], ['HTTP_ACCEPT' => 'application/json', 'HTTP_AUTHORIZATION' => 'Bearer ' . $token])->assertOk();

        $this->assertSame($logo, $value('header_logo'), 'an untouched logo input must keep the saved logo');
        $this->assertTrue(blank($value('marquee')), 'an emptied text field must be cleared');
        $this->assertSame('#8a1538', $value('brand_color'));
    }
}
