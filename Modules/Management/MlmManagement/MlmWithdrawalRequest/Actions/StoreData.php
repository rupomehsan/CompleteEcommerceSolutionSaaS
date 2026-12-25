<?php

namespace Modules\Management\MlmManagement\MlmWithdrawalRequest\Actions;

class StoreData
{
    static $model = \Modules\Management\MlmManagement\MlmWithdrawalRequest\Database\Models\Model::class;

    public static function execute($request)
    {
        try {
            $requestData = $request->validated();

            // Normalise JSON fields: decode the JSON string from the form
            // so the model cast can re-encode it correctly into the json column.
                            if (isset($requestData['meta']) && is_string($requestData['meta'])) {
                    $decoded = json_decode($requestData['meta'], true);
                    if (json_last_error() === JSON_ERROR_NONE) $requestData['meta'] = $decoded;
                }

            if ($data = self::$model::query()->create($requestData)) {
                return messageResponse('Item added successfully', $data, 201);
            }
        } catch (\Exception $e) {
            return messageResponse($e->getMessage(), [], 500, 'server_error');
        }
    }
}