<?php

namespace Modules\Management\ProductManagement\Attribute\Actions;

use Modules\Management\ProductManagement\Attribute\Database\Models\AttributeOptionModel;

class StoreData
{
    static $model = \Modules\Management\ProductManagement\Attribute\Database\Models\Model::class;

    public static function execute($request)
    {
        try {
            $requestData = $request->validated();
            unset($requestData['options']);

            if ($data = self::$model::query()->create($requestData)) {
                $options = $request->input('options', []);
                foreach ($options as $index => $option) {
                    if (empty($option['option_value'])) continue;
                    AttributeOptionModel::create([
                        'attribute_id'  => $data->id,
                        'option_value'  => $option['option_value'],
                        'color_code'    => $option['color_code'] ?? null,
                        'is_active'     => $option['is_active'] ?? 'yes',
                        'display_order' => $index + 1,
                    ]);
                }
                return messageResponse('Item added successfully', $data->load('options'), 201);
            }
        } catch (\Exception $e) {
            return messageResponse($e->getMessage(), [], 500, 'server_error');
        }
    }
}
