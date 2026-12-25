<?php

namespace Modules\Management\UserManagement\User\Actions;

use Illuminate\Support\Facades\Hash;

class UserChangePassword
{
    static $model = \Modules\Management\UserManagement\User\Database\Models\Model::class;

    public static function execute($request)
    {
        try {

            $user = self::$model::find(auth()->id());

            if (!$user || !Hash::check($request->current_password, $user->password)) {
                return response(['status' => 'validation_error', 'errors' => ['current_password' => ['Current password is not correct']]], 422);
            }

            $user->password = Hash::make($request->new_password);
            $user->save();
            return messageResponse('Password successfully changed', [], 201);
        } catch (\Exception $e) {
            return messageResponse($e->getMessage(), [], 500, 'server_error');
        }
    }
}
