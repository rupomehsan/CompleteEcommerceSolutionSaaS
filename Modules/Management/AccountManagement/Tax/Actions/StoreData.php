<?php

namespace Modules\Management\AccountManagement\Tax\Actions;

class StoreData
{
    static $model = \Modules\Management\AccountManagement\Tax\Database\Models\Model::class;

    public static function execute($request)
    {
        try {
            $requestData = $request->validated();

            // Normalise JSON fields: decode the JSON string from the form
            // so the model cast can re-encode it correctly into the json column.
                            if (isset($requestData['subtax_ids']) && is_string($requestData['subtax_ids'])) {
                    $decoded = json_decode($requestData['subtax_ids'], true);
                    if (json_last_error() === JSON_ERROR_NONE) $requestData['subtax_ids'] = $decoded;
                }

            if ($data = self::$model::query()->create($requestData)) {
                return messageResponse('Item added successfully', $data, 201);
            }
        } catch (\Exception $e) {
            return messageResponse($e->getMessage(), [], 500, 'server_error');
        }
    }
}