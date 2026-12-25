<?php

namespace Modules\Management\CrmManagement\SupportTicket\Controller;
use Modules\Management\CrmManagement\SupportTicket\Actions\GetAllData;
use Modules\Management\CrmManagement\SupportTicket\Actions\DestroyData;
use Modules\Management\CrmManagement\SupportTicket\Actions\GetSingleData;
use Modules\Management\CrmManagement\SupportTicket\Actions\StoreData;
use Modules\Management\CrmManagement\SupportTicket\Actions\UpdateData;
use Modules\Management\CrmManagement\SupportTicket\Actions\UpdateStatus;
use Modules\Management\CrmManagement\SupportTicket\Actions\SoftDelete;
use Modules\Management\CrmManagement\SupportTicket\Actions\RestoreData;
use Modules\Management\CrmManagement\SupportTicket\Actions\ImportData;
use Modules\Management\CrmManagement\SupportTicket\Validations\BulkActionsValidation;
use Modules\Management\CrmManagement\SupportTicket\Validations\DataStoreValidation;
use Modules\Management\CrmManagement\SupportTicket\Actions\BulkActions;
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