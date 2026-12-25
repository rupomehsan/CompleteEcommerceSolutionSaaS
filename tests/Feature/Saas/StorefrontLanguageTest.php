<?php

namespace Tests\Feature\Saas;

use App\Http\Middleware\SetLocale;
use Modules\Management\ProductManagement\Product\Database\Models\Model as Product;
use Modules\Management\SettingManagement\WebsiteSettings\Database\Models\Model as SettingTitle;
use Modules\Management\SettingManagement\WebsiteSettings\Database\Models\SettingValueModel;
use Tests\TenancyTestCase;

/** The storefront speaks Bangla and English: messages from the public API follow the visitor's language. */
class StorefrontLanguageTest extends TenancyTestCase
{
    private const BN = 'ধন্যবাদ! আপনার রিভিউ যাচাইয়ের পর প্রকাশ করা হবে।';
    private const EN = 'Thank you! Your review will be published after it is checked.';

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    private function reviewUrl($shop): string
    {
        $product = tenancy()->runAs($shop, fn () => Product::create(['name' => 'Lang test', 'regular_price' => 100, 'status' => 'active']));

        return $this->shopUrl($shop, "api/v1/public/products/{$product->slug}/reviews");
    }

    public function test_messages_are_bangla_unless_the_visitor_asked_for_english(): void
    {
        $url = $this->reviewUrl($this->makeTenant('lang-a'));
        $review = ['customer_name' => 'Rahim', 'rating' => 5, 'review_text' => 'Very good quality'];

        $this->postJson($url, $review)->assertCreated()->assertJsonPath('message', self::BN);
        $this->postJson($url, $review, ['X-Lang' => 'bn'])->assertJsonPath('message', self::BN);
        $this->postJson($url, $review, ['X-Lang' => 'en'])->assertJsonPath('message', self::EN);
        $this->call('POST', $url, $review, ['lang' => 'en'], [], ['HTTP_ACCEPT' => 'application/json'])->assertJsonPath('message', self::EN);
    }

    public function test_an_unknown_language_falls_back_to_bangla(): void
    {
        $url = $this->reviewUrl($this->makeTenant('lang-b'));

        $this->postJson($url, ['customer_name' => 'Rahim', 'rating' => 5, 'review_text' => 'Very good quality'], ['X-Lang' => '../../etc'])
            ->assertJsonPath('message', self::BN);
        $this->assertSame(['bn', 'en'], SetLocale::LOCALES);
    }

    public function test_the_english_file_covers_every_message_the_public_controllers_send(): void
    {
        $en = json_decode(file_get_contents(base_path('lang/en.json')), true);

        foreach (['PublicOrderController', 'PublicReviewController'] as $name) {
            $code = file_get_contents(base_path("Modules/Controllers/Frontend/{$name}.php"));
            preg_match_all("/__\\('([^']+)'\\)/u", $code, $calls);
            preg_match_all("/THANKS = '([^']+)'/u", $code, $consts);

            foreach (array_merge($calls[1], $consts[1]) as $key) {
                $this->assertArrayHasKey($key, $en, "lang/en.json is missing: {$key}");
                $this->assertNotSame('', trim($en[$key]));
            }
        }
    }

    public function test_the_shop_can_choose_which_language_visitors_see_first(): void
    {
        $shop = $this->makeTenant('lang-c');
        $this->get($this->shopUrl($shop))->assertInertia(fn ($p) => $p->where('shop.settings.default_language', 'bn'));

        tenancy()->runAs($shop, function () {
            $row = SettingTitle::create(['title' => 'default_language', 'status' => 'active']);
            SettingValueModel::create(['setting_title_id' => $row->id, 'title' => 'default_language', 'value' => 'en']);
        });
        $this->get($this->shopUrl($shop))->assertInertia(fn ($p) => $p->where('shop.settings.default_language', 'en'));

        tenancy()->runAs($shop, fn () => SettingValueModel::query()->where('title', 'default_language')->get()->each->update(['value' => 'fr']));
        $this->get($this->shopUrl($shop))->assertInertia(fn ($p) => $p->where('shop.settings.default_language', 'bn'));
    }
}
