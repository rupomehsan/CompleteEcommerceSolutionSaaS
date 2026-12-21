<?php

namespace Modules\Management\CMSManagement\ProductGallery\Actions;

class StoreData
{
    static $model = \Modules\Management\CMSManagement\ProductGallery\Database\Models\Model::class;

    public static function execute($request)
    {
        try {
            $requestData = $request->validated();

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
            unset($requestData['items']);

            if ($data = self::$model::query()->create($requestData)) {
                return messageResponse('Item added successfully', $data, 201);
            }
        } catch (\Exception $e) {
            return messageResponse($e->getMessage(),[], 500, 'server_error');
        }
    }
}
