<?php

namespace Modules\Management\OrderManagement\OrderReturn\Controller;
use Modules\Management\OrderManagement\OrderReturn\Actions\GetAllData;
use Modules\Management\OrderManagement\OrderReturn\Actions\DestroyData;
use Modules\Management\OrderManagement\OrderReturn\Actions\GetSingleData;
use Modules\Management\OrderManagement\OrderReturn\Actions\StoreData;
use Modules\Management\OrderManagement\OrderReturn\Actions\UpdateData;
use Modules\Management\OrderManagement\OrderReturn\Actions\UpdateStatus;
use Modules\Management\OrderManagement\OrderReturn\Actions\SoftDelete;
use Modules\Management\OrderManagement\OrderReturn\Actions\RestoreData;
use Modules\Management\OrderManagement\OrderReturn\Actions\ImportData;
use Modules\Management\OrderManagement\OrderReturn\Validations\BulkActionsValidation;
use Modules\Management\OrderManagement\OrderReturn\Validations\DataStoreValidation;
use Modules\Management\OrderManagement\OrderReturn\Actions\BulkActions;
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