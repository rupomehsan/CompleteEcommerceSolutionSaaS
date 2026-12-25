<?php

namespace Modules\Management\ConfigurationManagement\Division\Controller;
use Modules\Management\ConfigurationManagement\Division\Actions\GetAllData;
use Modules\Management\ConfigurationManagement\Division\Actions\DestroyData;
use Modules\Management\ConfigurationManagement\Division\Actions\GetSingleData;
use Modules\Management\ConfigurationManagement\Division\Actions\StoreData;
use Modules\Management\ConfigurationManagement\Division\Actions\UpdateData;
use Modules\Management\ConfigurationManagement\Division\Actions\UpdateStatus;
use Modules\Management\ConfigurationManagement\Division\Actions\SoftDelete;
use Modules\Management\ConfigurationManagement\Division\Actions\RestoreData;
use Modules\Management\ConfigurationManagement\Division\Actions\ImportData;
use Modules\Management\ConfigurationManagement\Division\Validations\BulkActionsValidation;
use Modules\Management\ConfigurationManagement\Division\Validations\DataStoreValidation;
use Modules\Management\ConfigurationManagement\Division\Actions\BulkActions;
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