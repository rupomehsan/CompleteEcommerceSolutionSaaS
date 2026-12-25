<?php

namespace Modules\Management\WebsiteManagement\Outlet\Controller;
use Modules\Management\WebsiteManagement\Outlet\Actions\GetAllData;
use Modules\Management\WebsiteManagement\Outlet\Actions\DestroyData;
use Modules\Management\WebsiteManagement\Outlet\Actions\GetSingleData;
use Modules\Management\WebsiteManagement\Outlet\Actions\StoreData;
use Modules\Management\WebsiteManagement\Outlet\Actions\UpdateData;
use Modules\Management\WebsiteManagement\Outlet\Actions\UpdateStatus;
use Modules\Management\WebsiteManagement\Outlet\Actions\SoftDelete;
use Modules\Management\WebsiteManagement\Outlet\Actions\RestoreData;
use Modules\Management\WebsiteManagement\Outlet\Actions\ImportData;
use Modules\Management\WebsiteManagement\Outlet\Validations\BulkActionsValidation;
use Modules\Management\WebsiteManagement\Outlet\Validations\DataStoreValidation;
use Modules\Management\WebsiteManagement\Outlet\Actions\BulkActions;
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