<?php

namespace Modules\Management\AccountManagement\AccountSubsidiaryLedger\Controller;
use Modules\Management\AccountManagement\AccountSubsidiaryLedger\Actions\GetAllData;
use Modules\Management\AccountManagement\AccountSubsidiaryLedger\Actions\DestroyData;
use Modules\Management\AccountManagement\AccountSubsidiaryLedger\Actions\GetSingleData;
use Modules\Management\AccountManagement\AccountSubsidiaryLedger\Actions\StoreData;
use Modules\Management\AccountManagement\AccountSubsidiaryLedger\Actions\UpdateData;
use Modules\Management\AccountManagement\AccountSubsidiaryLedger\Actions\UpdateStatus;
use Modules\Management\AccountManagement\AccountSubsidiaryLedger\Actions\SoftDelete;
use Modules\Management\AccountManagement\AccountSubsidiaryLedger\Actions\RestoreData;
use Modules\Management\AccountManagement\AccountSubsidiaryLedger\Actions\ImportData;
use Modules\Management\AccountManagement\AccountSubsidiaryLedger\Validations\BulkActionsValidation;
use Modules\Management\AccountManagement\AccountSubsidiaryLedger\Validations\DataStoreValidation;
use Modules\Management\AccountManagement\AccountSubsidiaryLedger\Actions\BulkActions;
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