<?php

namespace Modules\Management\ProductManagement\Attribute\Actions;

use Illuminate\Support\Facades\DB;
use Modules\Management\ProductManagement\Attribute\Database\Models\AttributeOptionModel;

class UpdateData
{
    static $model = \Modules\Management\ProductManagement\Attribute\Database\Models\Model::class;

    public static function execute($request, $slug)
    {
        try {
            if (!$data = self::$model::query()->where('slug', $slug)->first()) {
                return messageResponse('Data not found...', $data, 404, 'error');
            }

            $requestData = $request->validated();
            unset($requestData['options']);
            $data->update($requestData);

            $submittedOptions = $request->input('options', []);
            $submittedIds     = array_filter(array_column($submittedOptions, 'id'));

            // Delete options removed in the form (and clean up pivot)
            $toDelete = AttributeOptionModel::where('attribute_id', $data->id)
                ->when(!empty($submittedIds), fn($q) => $q->whereNotIn('id', $submittedIds))
                ->pluck('id');

            if ($toDelete->isNotEmpty()) {
                DB::table('product_attribute_options')->whereIn('attribute_option_id', $toDelete)->delete();
                AttributeOptionModel::whereIn('id', $toDelete->toArray())->delete();
            }

            // Update existing or create new options
            foreach ($submittedOptions as $index => $option) {
                if (empty($option['option_value'])) continue;
                if (!empty($option['id'])) {
                    AttributeOptionModel::where('id', $option['id'])->update([
                        'option_value'  => $option['option_value'],
                        'color_code'    => $option['color_code'] ?? null,
                        'is_active'     => $option['is_active'] ?? 'yes',
                        'display_order' => $index + 1,
                    ]);
                } else {
                    AttributeOptionModel::create([
                        'attribute_id'  => $data->id,
                        'option_value'  => $option['option_value'],
                        'color_code'    => $option['color_code'] ?? null,
                        'is_active'     => $option['is_active'] ?? 'yes',
                        'display_order' => $index + 1,
                    ]);
                }
            }

            return messageResponse('Item updated successfully', $data->load('options'), 201);
        } catch (\Exception $e) {
            return messageResponse($e->getMessage(), [], 500, 'server_error');
        }
    }
}
