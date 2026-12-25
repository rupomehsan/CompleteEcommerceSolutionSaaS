<?php

namespace Modules\Management\AccountManagement\MoneyTransfer\Controller;
use Modules\Management\AccountManagement\MoneyTransfer\Actions\GetAllData;
use Modules\Management\AccountManagement\MoneyTransfer\Actions\DestroyData;
use Modules\Management\AccountManagement\MoneyTransfer\Actions\GetSingleData;
use Modules\Management\AccountManagement\MoneyTransfer\Actions\StoreData;
use Modules\Management\AccountManagement\MoneyTransfer\Actions\UpdateData;
use Modules\Management\AccountManagement\MoneyTransfer\Actions\UpdateStatus;
use Modules\Management\AccountManagement\MoneyTransfer\Actions\SoftDelete;
use Modules\Management\AccountManagement\MoneyTransfer\Actions\RestoreData;
use Modules\Management\AccountManagement\MoneyTransfer\Actions\ImportData;
use Modules\Management\AccountManagement\MoneyTransfer\Validations\BulkActionsValidation;
use Modules\Management\AccountManagement\MoneyTransfer\Validations\DataStoreValidation;
use Modules\Management\AccountManagement\MoneyTransfer\Actions\BulkActions;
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