<?php

namespace Modules\Management\ConfigurationManagement\Union\Controller;
use Modules\Management\ConfigurationManagement\Union\Actions\GetAllData;
use Modules\Management\ConfigurationManagement\Union\Actions\DestroyData;
use Modules\Management\ConfigurationManagement\Union\Actions\GetSingleData;
use Modules\Management\ConfigurationManagement\Union\Actions\StoreData;
use Modules\Management\ConfigurationManagement\Union\Actions\UpdateData;
use Modules\Management\ConfigurationManagement\Union\Actions\UpdateStatus;
use Modules\Management\ConfigurationManagement\Union\Actions\SoftDelete;
use Modules\Management\ConfigurationManagement\Union\Actions\RestoreData;
use Modules\Management\ConfigurationManagement\Union\Actions\ImportData;
use Modules\Management\ConfigurationManagement\Union\Validations\BulkActionsValidation;
use Modules\Management\ConfigurationManagement\Union\Validations\DataStoreValidation;
use Modules\Management\ConfigurationManagement\Union\Actions\BulkActions;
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