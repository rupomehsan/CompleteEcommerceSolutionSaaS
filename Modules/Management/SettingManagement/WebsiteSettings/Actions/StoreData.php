<?php

namespace Modules\Management\SettingManagement\WebsiteSettings\Actions;

use Illuminate\Support\Facades\DB;

class StoreData
{
    static $model = \Modules\Management\SettingManagement\WebsiteSettings\Database\Models\Model::class;
    static $SettingValueModel = \Modules\Management\SettingManagement\WebsiteSettings\Database\Models\SettingValueModel::class;

    public static function execute()
    {
        try {
            $requestData = request()->all(); // Get all request data
            $responseData = [];

            foreach ($requestData as $title => $value) {
                // A text field the owner emptied arrives as null and clears the saved value.
                // A file input that was not touched is not in the request at all, so a saved logo stays.
                DB::transaction(function () use ($title, $value, &$responseData) {
                    $finalValue = $value; // Default to the provided value

                    // Every file input (site logo, header logo, footer logo, favicon) is stored as a path
                    if (request()->hasFile($title)) {
                        $finalValue = uploader(request()->file($title), 'uploads/settings');
                    }

                    // Update or create the setting title
                    $settingTitle = self::$model::updateOrCreate(
                        ['title' => $title],
                        ['title' => $title]
                    );

                    // Update or create the setting value
                    $settingValue = self::$SettingValueModel::updateOrCreate(
                        ['setting_title_id' => $settingTitle->id],
                        ['value' => $finalValue]
                    );

                    // Collect response data for success response
                    $responseData[] = [
                        'title' => $settingTitle->title,
                        'value' => $settingValue->value,
                    ];
                });
            }

            return messageResponse('Settings updated successfully', $responseData, 200);
        } catch (\Exception $e) {
            return messageResponse($e->getMessage(), [], 500, 'server_error');
        }
    }
}
