<?php

namespace Modules\Management\ProductManagement\Product\Actions;

class UpdateData
{
    static $model = \Modules\Management\ProductManagement\Product\Database\Models\Model::class;

    public static function execute($request, $slug)
    {
        try {
            if (!$data = self::$model::query()->where('slug', $slug)->first()) {
                return messageResponse('Data not found...', $data, 404, 'error');
            }

            $requestData = $request->validated();

            $keptImages = array_values(array_filter((array) $request->input('image_kept', [])));
            $uploadedImages = $keptImages;

            if ($request->hasFile('image')) {
                $files = $request->file('image');
                $files = is_array($files) ? $files : [$files];
                foreach ($files as $file) {
                    $uploadedImages[] = uploader($file, 'uploads/product');
                }
            }

            if ($request->has('image_present')) {
                $requestData['image'] = $uploadedImages;
            } elseif ($request->hasFile('image')) {
                $requestData['image'] = $uploadedImages;
            }

            unset($requestData['attribute_option_ids']);
            $data->update($requestData);

            // Always sync: if none checked, detach all; honour the submitted state
            if ($request->has('_has_attribute_options')) {
                $optionIds = array_filter((array) $request->input('attribute_option_ids', []));
                $data->attributeOptions()->sync($optionIds);
            }

            return messageResponse('Item updated successfully', $data, 201);
        } catch (\Exception $e) {
            return messageResponse($e->getMessage(), [], 500, 'server_error');
        }
    }
}
