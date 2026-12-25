<?php

namespace Modules\Management\MarketingManagement\PushNotification\Controller;
use Modules\Management\MarketingManagement\PushNotification\Actions\GetAllData;
use Modules\Management\MarketingManagement\PushNotification\Actions\DestroyData;
use Modules\Management\MarketingManagement\PushNotification\Actions\GetSingleData;
use Modules\Management\MarketingManagement\PushNotification\Actions\StoreData;
use Modules\Management\MarketingManagement\PushNotification\Actions\UpdateData;
use Modules\Management\MarketingManagement\PushNotification\Actions\UpdateStatus;
use Modules\Management\MarketingManagement\PushNotification\Actions\SoftDelete;
use Modules\Management\MarketingManagement\PushNotification\Actions\RestoreData;
use Modules\Management\MarketingManagement\PushNotification\Actions\ImportData;
use Modules\Management\MarketingManagement\PushNotification\Validations\BulkActionsValidation;
use Modules\Management\MarketingManagement\PushNotification\Validations\DataStoreValidation;
use Modules\Management\MarketingManagement\PushNotification\Actions\BulkActions;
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