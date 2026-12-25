<?php

namespace Modules\Management\SettingManagement\GoogleRecaptcha\Controller;
use Modules\Management\SettingManagement\GoogleRecaptcha\Actions\GetAllData;
use Modules\Management\SettingManagement\GoogleRecaptcha\Actions\DestroyData;
use Modules\Management\SettingManagement\GoogleRecaptcha\Actions\GetSingleData;
use Modules\Management\SettingManagement\GoogleRecaptcha\Actions\StoreData;
use Modules\Management\SettingManagement\GoogleRecaptcha\Actions\UpdateData;
use Modules\Management\SettingManagement\GoogleRecaptcha\Actions\UpdateStatus;
use Modules\Management\SettingManagement\GoogleRecaptcha\Actions\SoftDelete;
use Modules\Management\SettingManagement\GoogleRecaptcha\Actions\RestoreData;
use Modules\Management\SettingManagement\GoogleRecaptcha\Actions\ImportData;
use Modules\Management\SettingManagement\GoogleRecaptcha\Validations\BulkActionsValidation;
use Modules\Management\SettingManagement\GoogleRecaptcha\Validations\DataStoreValidation;
use Modules\Management\SettingManagement\GoogleRecaptcha\Actions\BulkActions;
use App\Http\Controllers\Controller as ControllersController;


class Controller extends ControllersController
{

    public function index( ){

        $data = GetAllData::execute();
        return $data;
    }

    public function store(DataStoreValidation $request)
    {
        $data = StoreData::execute($request);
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
         public function updateStatus()
    {
        $data = UpdateStatus::execute();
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