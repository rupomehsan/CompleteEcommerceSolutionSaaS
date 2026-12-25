<?php

namespace Modules\Management\ProductManagement\ProductWarranty\Controller;
use Modules\Management\ProductManagement\ProductWarranty\Actions\GetAllData;
use Modules\Management\ProductManagement\ProductWarranty\Actions\DestroyData;
use Modules\Management\ProductManagement\ProductWarranty\Actions\GetSingleData;
use Modules\Management\ProductManagement\ProductWarranty\Actions\StoreData;
use Modules\Management\ProductManagement\ProductWarranty\Actions\UpdateData;
use Modules\Management\ProductManagement\ProductWarranty\Actions\UpdateStatus;
use Modules\Management\ProductManagement\ProductWarranty\Actions\SoftDelete;
use Modules\Management\ProductManagement\ProductWarranty\Actions\RestoreData;
use Modules\Management\ProductManagement\ProductWarranty\Actions\ImportData;
use Modules\Management\ProductManagement\ProductWarranty\Validations\BulkActionsValidation;
use Modules\Management\ProductManagement\ProductWarranty\Validations\DataStoreValidation;
use Modules\Management\ProductManagement\ProductWarranty\Actions\BulkActions;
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