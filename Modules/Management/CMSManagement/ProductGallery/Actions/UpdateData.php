<?php

namespace Modules\Management\CMSManagement\ProductGallery\Actions;

class UpdateData
{
    static $model = \Modules\Management\CMSManagement\ProductGallery\Database\Models\Model::class;

    public static function execute($request,$slug)
    {
        try {
            if (!$data = self::$model::query()->where('slug', $slug)->first()) {
                return messageResponse('Data not found...',$data, 404, 'error');
            }
            $requestData = $request->validated();

            if ($request->has('items')) {
                $itemsRaw = json_decode($requestData['items'] ?? '[]', true);
                if (!is_array($itemsRaw)) {
                    $itemsRaw = [];
                }

                $items = [];
                foreach ($itemsRaw as $i => $item) {
                    $image = $item['image'] ?? null;
                    if ($request->hasFile("item_image_{$i}")) {
                        $image = uploader($request->file("item_image_{$i}"), 'uploads/CMSManagement/ProductGallery');
                    }
                    $items[] = [
                        'image' => $image,
                        'tag_text' => $item['tag_text'] ?? '',
                        'product_code' => $item['product_code'] ?? '',
                    ];
                }

                $requestData['images'] = json_encode(array_values($items));
            }
            unset($requestData['items']);

            $data->update($requestData);
            return messageResponse('Item updated successfully',$data, 201);
        } catch (\Exception $e) {
            return messageResponse($e->getMessage(),[], 500, 'server_error');
        }
    }
}
