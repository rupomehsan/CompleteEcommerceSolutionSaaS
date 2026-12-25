<?php

namespace Modules\Management\WebsiteManagement\PromotionalBanner\Actions;

class UpdateData
{
    static $model = \Modules\Management\WebsiteManagement\PromotionalBanner\Database\Models\Model::class;

    public static function execute($request, $slug)
    {
        try {
            if (!$data = self::$model::query()->where('slug', $slug)->first()) {
                return messageResponse('Data not found...', $data, 404, 'error');
            }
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
            
            $data->update($requestData);
            return messageResponse('Item updated successfully', $data, 201);
        } catch (\Exception $e) {
            return messageResponse($e->getMessage(), [], 500, 'server_error');
        }
    }
}