<?php

namespace Modules\Management\CMSManagement\PriceHighlight\Controller;
use Modules\Management\CMSManagement\PriceHighlight\Actions\GetAllData;
use Modules\Management\CMSManagement\PriceHighlight\Actions\DestroyData;
use Modules\Management\CMSManagement\PriceHighlight\Actions\GetSingleData;
use Modules\Management\CMSManagement\PriceHighlight\Actions\StoreData;
use Modules\Management\CMSManagement\PriceHighlight\Actions\UpdateData;
use Modules\Management\CMSManagement\PriceHighlight\Actions\UpdateStatus;
use Modules\Management\CMSManagement\PriceHighlight\Actions\SoftDelete;
use Modules\Management\CMSManagement\PriceHighlight\Actions\RestoreData;
use Modules\Management\CMSManagement\PriceHighlight\Actions\ImportData;
use Modules\Management\CMSManagement\PriceHighlight\Validations\BulkActionsValidation;
use Modules\Management\CMSManagement\PriceHighlight\Validations\DataStoreValidation;
use Modules\Management\CMSManagement\PriceHighlight\Actions\BulkActions;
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