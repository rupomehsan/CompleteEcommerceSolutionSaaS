<?php

namespace Modules\Management\FAQManagement\FAQ\Actions;

use Illuminate\Support\Facades\DB;

class BulkUpsert
{
    static $model = \Modules\Management\FAQManagement\FAQ\Database\Models\Model::class;

    public static function execute($request)
    {
        try {
            $items = $request->input('items', []);
            $deletedSlugs = $request->input('deleted_slugs', []);

            DB::transaction(function () use ($items, $deletedSlugs) {
                if (!empty($deletedSlugs)) {
                    self::$model::whereIn('slug', $deletedSlugs)->forceDelete();
                }

                foreach ($items as $item) {
                    $payload = [
                        'question' => $item['question'] ?? '',
                        'answer' => $item['answer'] ?? '',
                        'category' => $item['category'] ?? '',
                        'display_order' => $item['display_order'] ?? 0,
                        'is_active' => 'yes',
                    ];

                    $row = !empty($item['slug'])
                        ? self::$model::where('slug', $item['slug'])->first()
                        : null;

                    if ($row) {
                        $row->update($payload);
                    } else {
                        self::$model::create($payload);
                    }
                }
            });

            $fresh = self::$model::active()->orderBy('display_order')->get();
            return messageResponse('Items saved successfully', $fresh, 200);
        } catch (\Exception $e) {
            return messageResponse($e->getMessage(), [], 500, 'server_error');
        }
    }
}
