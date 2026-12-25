<?php

namespace Modules\Management\SettingManagement\WebsiteSettings\Controller;
use Modules\Management\SettingManagement\WebsiteSettings\Actions\GetAllData;
use Modules\Management\SettingManagement\WebsiteSettings\Actions\DestroyData;
use Modules\Management\SettingManagement\WebsiteSettings\Actions\GetSingleData;
use Modules\Management\SettingManagement\WebsiteSettings\Actions\StoreData;
use Modules\Management\SettingManagement\WebsiteSettings\Actions\UpdateData;
use Modules\Management\SettingManagement\WebsiteSettings\Actions\SoftDelete;
use Modules\Management\SettingManagement\WebsiteSettings\Actions\RestoreData;
use Modules\Management\SettingManagement\WebsiteSettings\Actions\ImportData;
use Modules\Management\SettingManagement\WebsiteSettings\Validations\BulkActionsValidation;
use Modules\Management\SettingManagement\WebsiteSettings\Validations\DataStoreValidation;
use Modules\Management\SettingManagement\WebsiteSettings\Actions\BulkActions;
use App\Http\Controllers\Controller as ControllersController;


class Controller extends ControllersController
{

    public function index( ){

        // the storefront reads this without logging in: the same answer for every visitor, so it is cached per shop
        if (!auth('api')->check()) {
            return \App\Support\ShopCache::response('public-website-settings', fn () => $this->listing());
        }

        return $this->listing();
    }

    private function listing()
    {
        $data = GetAllData::execute();

        // The storefront reads this endpoint without logging in: never hand out SMTP / gateway secrets.
        if (!auth('api')->check() && $data instanceof \Illuminate\Http\Response) {
            $secret = ['mail_host', 'mail_port', 'mail_username', 'mail_password', 'mail_encryption', 'mail_from_address', 'mail_from_name', 'payment_store_id', 'payment_store_password'];
            $json = json_decode(json_encode($data->getOriginalContent()), true);
            $key = isset($json['data']['data']) ? 'nested' : 'flat';
            $rows = $key === 'nested' ? $json['data']['data'] : ($json['data'] ?? null);
            if (is_array($rows)) {
                $rows = array_values(array_filter($rows, fn ($r) => !in_array($r['title'] ?? '', $secret, true)));
                if ($key === 'nested') { $json['data']['data'] = $rows; } else { $json['data'] = $rows; }
                return response($json, $data->getStatusCode());
            }
        }
        return $data;
    }

    public function store(  )
    {
        $data = StoreData::execute();
        return $data;
    }

    public function show($slug)
    {
        $data = GetSingleData::execute($slug);
        return $data;
    }

    public function update(DataStoreValidation $request, $slug)
    {
        $data = UpdateData::execute($request, $slug);
        return $data;
    }

    public function softDelete()
    {
        $data = SoftDelete::execute();
        return $data;
    }
    public function destroy($slug)
    {
        $data = DestroyData::execute($slug);
        return $data;
    }
    public function restore()
    {
        $data = RestoreData::execute();
        return $data;
    }
    public function import()
    {
        $data = ImportData::execute();
        return $data;
    }
    public function bulkAction(BulkActionsValidation $request)
    {
        $data = BulkActions::execute($request);
        return $data;
    }

}
