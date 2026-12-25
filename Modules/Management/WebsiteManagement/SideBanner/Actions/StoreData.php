<?php

namespace Modules\Management\WebsiteManagement\SideBanner\Actions;

class StoreData
{
    static $model = \Modules\Management\WebsiteManagement\SideBanner\Database\Models\Model::class;

    public static function execute($request)
    {
        try {
            $requestData = $request->validated();

            // Process file uploads
                            if ($request->hasFile('banner_img')) {
                    $requestData['banner_img'] = uploader($request->file('banner_img'), 'uploads/WebsiteManagement/SideBanner');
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