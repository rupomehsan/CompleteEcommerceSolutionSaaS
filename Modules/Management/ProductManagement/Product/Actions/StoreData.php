<?php

namespace Modules\Management\ProductManagement\Product\Actions;

class StoreData
{
    static $model = \Modules\Management\ProductManagement\Product\Database\Models\Model::class;

    public static function execute($request)
    {
        try {
            // SaaS: plan limit on the number of products
            if (!\App\Tenancy\PlanLimits::allows('max_products', self::$model::query()->count())) {
                return \App\Tenancy\PlanLimits::denied('আপনার প্ল্যানে আর প্রোডাক্ট যোগ করা যাবে না। আপগ্রেড করুন।');
            }

            $requestData = $request->validated();

            $uploadedImages = [];
            if ($request->hasFile('image')) {
                $files = $request->file('image');
                $files = is_array($files) ? $files : [$files];
                foreach ($files as $file) {
                    $uploadedImages[] = uploader($file, 'uploads/product');
                }
            }
            $requestData['image'] = $uploadedImages;

            unset($requestData['attribute_option_ids']);

            if ($data = self::$model::query()->create($requestData)) {
                $optionIds = array_filter((array) $request->input('attribute_option_ids', []));
                if (!empty($optionIds)) {
                    $data->attributeOptions()->sync($optionIds);
                }
                return messageResponse('Item added successfully', $data, 201);
            }
        } catch (\Exception $e) {
            return messageResponse($e->getMessage(), [], 500, 'server_error');
        }
    }
}
