<?php

namespace Modules\Management\MlmManagement\PassiveIncomeContent\Controller;
use Modules\Management\MlmManagement\PassiveIncomeContent\Actions\GetAllData;
use Modules\Management\MlmManagement\PassiveIncomeContent\Actions\DestroyData;
use Modules\Management\MlmManagement\PassiveIncomeContent\Actions\GetSingleData;
use Modules\Management\MlmManagement\PassiveIncomeContent\Actions\StoreData;
use Modules\Management\MlmManagement\PassiveIncomeContent\Actions\UpdateData;
use Modules\Management\MlmManagement\PassiveIncomeContent\Actions\UpdateStatus;
use Modules\Management\MlmManagement\PassiveIncomeContent\Actions\SoftDelete;
use Modules\Management\MlmManagement\PassiveIncomeContent\Actions\RestoreData;
use Modules\Management\MlmManagement\PassiveIncomeContent\Actions\ImportData;
use Modules\Management\MlmManagement\PassiveIncomeContent\Validations\BulkActionsValidation;
use Modules\Management\MlmManagement\PassiveIncomeContent\Validations\DataStoreValidation;
use Modules\Management\MlmManagement\PassiveIncomeContent\Actions\BulkActions;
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