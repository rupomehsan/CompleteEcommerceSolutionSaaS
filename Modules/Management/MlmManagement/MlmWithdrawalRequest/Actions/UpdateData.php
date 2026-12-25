<?php

namespace Modules\Management\MlmManagement\MlmWithdrawalRequest\Actions;

class UpdateData
{
    static $model = \Modules\Management\MlmManagement\MlmWithdrawalRequest\Database\Models\Model::class;

    public static function execute($request, $slug)
    {
        try {
            if (!$data = self::$model::query()->where('slug', $slug)->first()) {
                return messageResponse('Data not found...', $data, 404, 'error');
            }
            $requestData = $request->validated();

            // Normalise JSON fields: decode the JSON string from the form
            // so the model cast can re-encode it correctly into the json column.
                            if (isset($requestData['meta']) && is_string($requestData['meta'])) {
                    $decoded = json_decode($requestData['meta'], true);
                    if (json_last_error() === JSON_ERROR_NONE) $requestData['meta'] = $decoded;
                }

            $data->update($requestData);
            return messageResponse('Item updated successfully', $data, 201);
        } catch (\Exception $e) {
            return messageResponse($e->getMessage(), [], 500, 'server_error');
        }
    }
}