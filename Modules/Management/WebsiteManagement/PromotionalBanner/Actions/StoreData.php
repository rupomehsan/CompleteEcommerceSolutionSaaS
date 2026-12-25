<?php

namespace Modules\Management\WebsiteManagement\PromotionalBanner\Actions;

class StoreData
{
    static $model = \Modules\Management\WebsiteManagement\PromotionalBanner\Database\Models\Model::class;

    public static function execute($request)
    {
        try {
            $requestData = $request->validated();

            // Process file uploads
                            if ($request->hasFile('icon')) {
                    $requestData['icon'] = uploader($request->file('icon'), 'uploads/WebsiteManagement/PromotionalBanner');
                }
                if ($request->hasFile('background_image')) {
                    $requestData['background_image'] = uploader($request->file('background_image'), 'uploads/WebsiteManagement/PromotionalBanner');
                }
                if ($request->hasFile('product_image')) {
                    $requestData['product_image'] = uploader($request->file('product_image'), 'uploads/WebsiteManagement/PromotionalBanner');
                }

            // Normalise JSON fields: decode the JSON string from the form
            // so the model cast can re-encode it correctly into the json column.
            
            if ($data = self::$model::query()->create($requestData)) {
                return messageResponse('Item added successfully', $data, 201);
            }
        } catch (\Exception $e) {
            return messageResponse($e->getMessage(), [], 500, 'server_error');
        }
    }
}