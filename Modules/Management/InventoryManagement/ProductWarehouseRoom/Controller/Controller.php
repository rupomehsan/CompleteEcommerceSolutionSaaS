<?php

namespace Modules\Management\InventoryManagement\ProductWarehouseRoom\Controller;
use Modules\Management\InventoryManagement\ProductWarehouseRoom\Actions\GetAllData;
use Modules\Management\InventoryManagement\ProductWarehouseRoom\Actions\DestroyData;
use Modules\Management\InventoryManagement\ProductWarehouseRoom\Actions\GetSingleData;
use Modules\Management\InventoryManagement\ProductWarehouseRoom\Actions\StoreData;
use Modules\Management\InventoryManagement\ProductWarehouseRoom\Actions\UpdateData;
use Modules\Management\InventoryManagement\ProductWarehouseRoom\Actions\UpdateStatus;
use Modules\Management\InventoryManagement\ProductWarehouseRoom\Actions\SoftDelete;
use Modules\Management\InventoryManagement\ProductWarehouseRoom\Actions\RestoreData;
use Modules\Management\InventoryManagement\ProductWarehouseRoom\Actions\ImportData;
use Modules\Management\InventoryManagement\ProductWarehouseRoom\Validations\BulkActionsValidation;
use Modules\Management\InventoryManagement\ProductWarehouseRoom\Validations\DataStoreValidation;
use Modules\Management\InventoryManagement\ProductWarehouseRoom\Actions\BulkActions;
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