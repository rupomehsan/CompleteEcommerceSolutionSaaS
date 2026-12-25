<?php

namespace Modules\Management\InventoryManagement\ProductPurchaseQuotation\Controller;
use Modules\Management\InventoryManagement\ProductPurchaseQuotation\Actions\GetAllData;
use Modules\Management\InventoryManagement\ProductPurchaseQuotation\Actions\DestroyData;
use Modules\Management\InventoryManagement\ProductPurchaseQuotation\Actions\GetSingleData;
use Modules\Management\InventoryManagement\ProductPurchaseQuotation\Actions\StoreData;
use Modules\Management\InventoryManagement\ProductPurchaseQuotation\Actions\UpdateData;
use Modules\Management\InventoryManagement\ProductPurchaseQuotation\Actions\UpdateStatus;
use Modules\Management\InventoryManagement\ProductPurchaseQuotation\Actions\SoftDelete;
use Modules\Management\InventoryManagement\ProductPurchaseQuotation\Actions\RestoreData;
use Modules\Management\InventoryManagement\ProductPurchaseQuotation\Actions\ImportData;
use Modules\Management\InventoryManagement\ProductPurchaseQuotation\Validations\BulkActionsValidation;
use Modules\Management\InventoryManagement\ProductPurchaseQuotation\Validations\DataStoreValidation;
use Modules\Management\InventoryManagement\ProductPurchaseQuotation\Actions\BulkActions;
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