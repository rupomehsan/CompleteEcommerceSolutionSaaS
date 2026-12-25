<?php

namespace Modules\Management\InventoryManagement\ProductWarehouseRoomCarton\Controller;
use Modules\Management\InventoryManagement\ProductWarehouseRoomCarton\Actions\GetAllData;
use Modules\Management\InventoryManagement\ProductWarehouseRoomCarton\Actions\DestroyData;
use Modules\Management\InventoryManagement\ProductWarehouseRoomCarton\Actions\GetSingleData;
use Modules\Management\InventoryManagement\ProductWarehouseRoomCarton\Actions\StoreData;
use Modules\Management\InventoryManagement\ProductWarehouseRoomCarton\Actions\UpdateData;
use Modules\Management\InventoryManagement\ProductWarehouseRoomCarton\Actions\UpdateStatus;
use Modules\Management\InventoryManagement\ProductWarehouseRoomCarton\Actions\SoftDelete;
use Modules\Management\InventoryManagement\ProductWarehouseRoomCarton\Actions\RestoreData;
use Modules\Management\InventoryManagement\ProductWarehouseRoomCarton\Actions\ImportData;
use Modules\Management\InventoryManagement\ProductWarehouseRoomCarton\Validations\BulkActionsValidation;
use Modules\Management\InventoryManagement\ProductWarehouseRoomCarton\Validations\DataStoreValidation;
use Modules\Management\InventoryManagement\ProductWarehouseRoomCarton\Actions\BulkActions;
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