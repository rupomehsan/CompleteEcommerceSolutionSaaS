<?php

namespace Modules\Management\CrmManagement\CustomerSourceType\Controller;
use Modules\Management\CrmManagement\CustomerSourceType\Actions\GetAllData;
use Modules\Management\CrmManagement\CustomerSourceType\Actions\DestroyData;
use Modules\Management\CrmManagement\CustomerSourceType\Actions\GetSingleData;
use Modules\Management\CrmManagement\CustomerSourceType\Actions\StoreData;
use Modules\Management\CrmManagement\CustomerSourceType\Actions\UpdateData;
use Modules\Management\CrmManagement\CustomerSourceType\Actions\UpdateStatus;
use Modules\Management\CrmManagement\CustomerSourceType\Actions\SoftDelete;
use Modules\Management\CrmManagement\CustomerSourceType\Actions\RestoreData;
use Modules\Management\CrmManagement\CustomerSourceType\Actions\ImportData;
use Modules\Management\CrmManagement\CustomerSourceType\Validations\BulkActionsValidation;
use Modules\Management\CrmManagement\CustomerSourceType\Validations\DataStoreValidation;
use Modules\Management\CrmManagement\CustomerSourceType\Actions\BulkActions;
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