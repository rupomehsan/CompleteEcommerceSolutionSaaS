<?php

namespace Modules\Management\WebsiteManagement\AboutPage\Actions;

class UpdateData
{
    static $model = \Modules\Management\WebsiteManagement\AboutPage\Database\Models\Model::class;

    public static function execute($request, $slug)
    {
        try {
            if (!$data = self::$model::query()->where('slug', $slug)->first()) {
                return messageResponse('Data not found...', $data, 404, 'error');
            }
            $requestData = $request->validated();

            // Process file uploads
                            if ($request->hasFile('banner_bg')) {
                    $requestData['banner_bg'] = uploader($request->file('banner_bg'), 'uploads/WebsiteManagement/AboutPage');
                }
                if ($request->hasFile('image')) {
                    $requestData['image'] = uploader($request->file('image'), 'uploads/WebsiteManagement/AboutPage');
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