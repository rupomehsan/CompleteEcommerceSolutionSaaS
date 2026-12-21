<?php

namespace Modules\Management\CMSManagement\ProductGallery\Controller;
use Modules\Management\CMSManagement\ProductGallery\Actions\GetAllData;
use Modules\Management\CMSManagement\ProductGallery\Actions\DestroyData;
use Modules\Management\CMSManagement\ProductGallery\Actions\GetSingleData;
use Modules\Management\CMSManagement\ProductGallery\Actions\StoreData;
use Modules\Management\CMSManagement\ProductGallery\Actions\UpdateData;
use Modules\Management\CMSManagement\ProductGallery\Actions\UpdateStatus;
use Modules\Management\CMSManagement\ProductGallery\Actions\SoftDelete;
use Modules\Management\CMSManagement\ProductGallery\Actions\RestoreData;
use Modules\Management\CMSManagement\ProductGallery\Actions\ImportData;
use Modules\Management\CMSManagement\ProductGallery\Validations\BulkActionsValidation;
use Modules\Management\CMSManagement\ProductGallery\Validations\DataStoreValidation;
use Modules\Management\CMSManagement\ProductGallery\Actions\BulkActions;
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