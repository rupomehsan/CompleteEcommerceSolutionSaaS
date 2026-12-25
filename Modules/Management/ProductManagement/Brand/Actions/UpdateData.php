<?php

namespace Modules\Management\ProductManagement\Brand\Actions;

class UpdateData
{
    static $model = \Modules\Management\ProductManagement\Brand\Database\Models\Model::class;

    public static function execute($request, $slug)
    {
        try {
            if (!$data = self::$model::query()->where('slug', $slug)->first()) {
                return messageResponse('Data not found...', $data, 404, 'error');
            }
            $requestData = $request->validated();

            // Process file uploads
                            if ($request->hasFile('logo')) {
                    $requestData['logo'] = uploader($request->file('logo'), 'uploads/ProductManagement/Brand');
                }
                if ($request->hasFile('banner')) {
                    $requestData['banner'] = uploader($request->file('banner'), 'uploads/ProductManagement/Brand');
                }

            // Normalise JSON fields: decode the JSON string from the form
            // so the model cast can re-encode it correctly into the json column.
                            if (isset($requestData['categories']) && is_string($requestData['categories'])) {
                    $decoded = json_decode($requestData['categories'], true);
                    if (json_last_error() === JSON_ERROR_NONE) $requestData['categories'] = $decoded;
                }
                if (isset($requestData['subcategories']) && is_string($requestData['subcategories'])) {
                    $decoded = json_decode($requestData['subcategories'], true);
                    if (json_last_error() === JSON_ERROR_NONE) $requestData['subcategories'] = $decoded;
                }
                if (isset($requestData['childcategories']) && is_string($requestData['childcategories'])) {
                    $decoded = json_decode($requestData['childcategories'], true);
                    if (json_last_error() === JSON_ERROR_NONE) $requestData['childcategories'] = $decoded;
                }

            $data->update($requestData);
            return messageResponse('Item updated successfully', $data, 201);
        } catch (\Exception $e) {
            return messageResponse($e->getMessage(), [], 500, 'server_error');
        }
    }
}