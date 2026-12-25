<?php

namespace Modules\Management\MarketingManagement\SmsTemplate\Controller;
use Modules\Management\MarketingManagement\SmsTemplate\Actions\GetAllData;
use Modules\Management\MarketingManagement\SmsTemplate\Actions\DestroyData;
use Modules\Management\MarketingManagement\SmsTemplate\Actions\GetSingleData;
use Modules\Management\MarketingManagement\SmsTemplate\Actions\StoreData;
use Modules\Management\MarketingManagement\SmsTemplate\Actions\UpdateData;
use Modules\Management\MarketingManagement\SmsTemplate\Actions\UpdateStatus;
use Modules\Management\MarketingManagement\SmsTemplate\Actions\SoftDelete;
use Modules\Management\MarketingManagement\SmsTemplate\Actions\RestoreData;
use Modules\Management\MarketingManagement\SmsTemplate\Actions\ImportData;
use Modules\Management\MarketingManagement\SmsTemplate\Validations\BulkActionsValidation;
use Modules\Management\MarketingManagement\SmsTemplate\Validations\DataStoreValidation;
use Modules\Management\MarketingManagement\SmsTemplate\Actions\BulkActions;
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