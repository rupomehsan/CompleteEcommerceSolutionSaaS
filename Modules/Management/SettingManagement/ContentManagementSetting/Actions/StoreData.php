<?php

namespace Modules\Management\SettingManagement\ContentManagementSetting\Actions;

class StoreData
{
    static $model = \Modules\Management\SettingManagement\ContentManagementSetting\Database\Models\Model::class;

    public static function execute($request)
    {
        try {
            $requestData = $request->validated();

            if ($data = self::$model::query()->create($requestData)) {
                return messageResponse('Item added successfully', $data, 201);
            }
        } catch (\Exception $e) {
            return messageResponse($e->getMessage(),[], 500, 'server_error');
        }
    }
}