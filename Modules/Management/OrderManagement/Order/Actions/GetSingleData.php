<?php

namespace Modules\Management\OrderManagement\Order\Actions;



class GetSingleData
{
    static $model = \Modules\Management\OrderManagement\Order\Database\Models\Model::class;

    public static function execute($slug)
    {
        try {
                             $with = [
                                'order_items.product.category.parent',
                                'order_items.product.attributeOptions.attribute',
                             ];

            $fields = request()->input('fields') ?? ['*'];
            if (!$data = self::$model::query()->with($with)->select($fields)->where('slug', $slug)->first()) {
                return messageResponse('Data not found...',$data, 404, 'error');
            }
            return entityResponse($data);
        } catch (\Exception $e) {
            return messageResponse($e->getMessage(),[], 500, 'server_error');
        }
    }
}