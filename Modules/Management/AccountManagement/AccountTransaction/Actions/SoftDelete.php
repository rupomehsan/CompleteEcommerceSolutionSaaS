<?php

namespace Modules\Management\AccountManagement\AccountTransaction\Actions;

class SoftDelete
{
    static $model = \Modules\Management\AccountManagement\AccountTransaction\Database\Models\Model::class;

    public static function execute()
    {
        try {
            if (!$data = self::$model::where('slug', request()->slug)->first()) {
                return messageResponse('Data not found...', $data, 404, 'error');
            }

            $data->delete();
            return messageResponse('Item Successfully soft deleted', [], 200, 'success');
        } catch (\Exception $e) {
            return messageResponse($e->getMessage(),[], 500, 'server_error');
        }
    }
}