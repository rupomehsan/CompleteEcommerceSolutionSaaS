<?php

namespace Modules\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\Support\Arrayable;
use Illuminate\Support\Facades\Cache;
use Modules\Management\SettingManagement\ContentManagementSetting\Database\Models\Model as ContentVisibility;
use Modules\Management\CMSManagement\HeroSection\Database\Models\Model as HeroSection;
use Modules\Management\CMSManagement\VideoBottomText\Database\Models\Model as VideoBottomText;
use Modules\Management\CMSManagement\ProductGallery\Database\Models\Model as ProductGallery;
use Modules\Management\CMSManagement\AtAGlanceStat\Database\Models\Model as AtAGlanceStat;
use Modules\Management\CMSManagement\ProductDetail\Database\Models\Model as ProductDetail;
use Modules\Management\CMSManagement\BenefitCard\Database\Models\Model as BenefitCard;
use Modules\Management\CMSManagement\TrustStripItem\Database\Models\Model as TrustStripItem;
use Modules\Management\CMSManagement\ComboPrice\Database\Models\Model as ComboPrice;
use Modules\Management\CMSManagement\PriceHighlight\Database\Models\Model as PriceHighlight;
use Modules\Management\CMSManagement\ProductUseBenefit\Database\Models\Model as ProductUseBenefit;
use Modules\Management\CMSManagement\HowToGet\Database\Models\Model as HowToGet;
use Modules\Management\CMSManagement\OrderForm\Database\Models\Model as OrderForm;
use Modules\Management\CMSManagement\WhyFromUs\Database\Models\Model as WhyFromUs;
use Modules\Management\CMSManagement\OrderGuide\Database\Models\Model as OrderGuide;
use Modules\Management\CMSManagement\FaqHeader\Database\Models\Model as FaqHeader;

class HomePageCmsController extends Controller
{
    /**
     * Aggregates every CMS homepage section into a single response so the
     * frontend can populate its store with one request instead of one
     * request per section.
     *
     * Cached per shop for 10 minutes; FlushTenantCache clears it after admin edits.
     */
    public function index()
    {
        $data = Cache::remember(tenant_key('homepage-cms'), now()->addMinutes(10), fn () => $this->build());

        return messageResponse('Homepage CMS data', $data, 200);
    }

    private function build(): array
    {
        $single = function (string $model) {
            return $model::query()->active()->latest('id')->first();
        };

        $data = [
            'content_visibility' => ContentVisibility::query()->get(['title', 'is_active']),
            'hero'                => $single(HeroSection::class),
            'video_bottom_text'   => $single(VideoBottomText::class),
            'product_gallery'     => $single(ProductGallery::class),
            'at_a_glance'         => $single(AtAGlanceStat::class),
            'product_details'     => $single(ProductDetail::class),
            'benefit_cards'       => BenefitCard::query()->active()->orderBy('display_order')->get(),
            'trust_strip'         => $single(TrustStripItem::class),
            'combo_price'         => $single(ComboPrice::class),
            'price_highlight'     => $single(PriceHighlight::class),
            'product_use_benefits'=> $single(ProductUseBenefit::class),
            'how_to_get'          => $single(HowToGet::class),
            'order_form'          => $single(OrderForm::class),
            'why_from_us'         => $single(WhyFromUs::class),
            'order_guide'         => $single(OrderGuide::class),
            'faq_header'          => $single(FaqHeader::class),
        ];

        // Plain arrays cache cleanly and serialize to the same JSON as before
        return array_map(fn ($v) => $v instanceof Arrayable ? $v->toArray() : $v, $data);
    }
}
