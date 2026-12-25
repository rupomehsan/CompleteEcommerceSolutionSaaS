<?php

namespace Modules\Management\WebsiteManagement\TermsAndPolicy\Actions;

class StoreData
{
    static $model = \Modules\Management\WebsiteManagement\TermsAndPolicy\Database\Models\Model::class;

    public static function execute($request)
    {
        try {
            $requestData = $request->validated();

            // Process file uploads
                            if ($request->hasFile('terms_bg')) {
                    $requestData['terms_bg'] = uploader($request->file('terms_bg'), 'uploads/WebsiteManagement/TermsAndPolicy');
                }
                if ($request->hasFile('privacy_policy_bg')) {
                    $requestData['privacy_policy_bg'] = uploader($request->file('privacy_policy_bg'), 'uploads/WebsiteManagement/TermsAndPolicy');
                }
                if ($request->hasFile('shipping_policy_bg')) {
                    $requestData['shipping_policy_bg'] = uploader($request->file('shipping_policy_bg'), 'uploads/WebsiteManagement/TermsAndPolicy');
                }
                if ($request->hasFile('return_policy_bg')) {
                    $requestData['return_policy_bg'] = uploader($request->file('return_policy_bg'), 'uploads/WebsiteManagement/TermsAndPolicy');
                }

            // Normalise JSON fields: decode the JSON string from the form
            // so the model cast can re-encode it correctly into the json column.
            
            if ($data = self::$model::query()->create($requestData)) {
                return messageResponse('Item added successfully', $data, 201);
            }
        } catch (\Exception $e) {
            return messageResponse($e->getMessage(), [], 500, 'server_error');
        }
    }
}