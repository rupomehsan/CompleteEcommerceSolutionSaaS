<?php

namespace Modules\Management\CrmManagement\CustomerCategory\Controller;
use Modules\Management\CrmManagement\CustomerCategory\Actions\GetAllData;
use Modules\Management\CrmManagement\CustomerCategory\Actions\DestroyData;
use Modules\Management\CrmManagement\CustomerCategory\Actions\GetSingleData;
use Modules\Management\CrmManagement\CustomerCategory\Actions\StoreData;
use Modules\Management\CrmManagement\CustomerCategory\Actions\UpdateData;
use Modules\Management\CrmManagement\CustomerCategory\Actions\UpdateStatus;
use Modules\Management\CrmManagement\CustomerCategory\Actions\SoftDelete;
use Modules\Management\CrmManagement\CustomerCategory\Actions\RestoreData;
use Modules\Management\CrmManagement\CustomerCategory\Actions\ImportData;
use Modules\Management\CrmManagement\CustomerCategory\Validations\BulkActionsValidation;
use Modules\Management\CrmManagement\CustomerCategory\Validations\DataStoreValidation;
use Modules\Management\CrmManagement\CustomerCategory\Actions\BulkActions;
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