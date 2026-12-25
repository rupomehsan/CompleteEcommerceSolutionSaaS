<?php

namespace Modules\Management\InventoryManagement\ProductPurchaseOrder\Actions;

class GetAllData
{
    static $model = \Modules\Management\InventoryManagement\ProductPurchaseOrder\Database\Models\Model::class;

    /** Cached per shop (ShopCache::list): any admin change, or a change of the shop's data, drops it. */
    public static function execute()
    {
        return \App\Support\ShopCache::list(self::class, fn () => self::run());
    }

    public static function run()
    {
        try {

            $pageLimit = request()->input('limit') ?? 10;
            $orderByColumn = request()->input('sort_by_col') ?? 'id';
            $orderByType = request()->input('sort_type') ?? 'desc';
            $status = request()->input('status') ?? 'active';
            $fields = request()->input('fields') ?? '*';
            $start_date = request()->input('start_date');
            $end_date = request()->input('end_date');

                            $with = ['productWarehouseId', 'productWarehouseRoomId', 'productWarehouseRoomCartonId', 'productSupplierId', 'productPurchaseQuotationId'];

            $condition = [];

            $data = self::$model::query();

            if (request()->has('search') && request()->input('search')) {
                $searchKey = request()->input('search');
                $data = $data->where(function ($q) use ($searchKey) {
    $q->where('product_warehouse_id', 'like', '%' . $searchKey . '%');    

    $q->orWhere('product_warehouse_room_id', 'like', '%' . $searchKey . '%');    

    $q->orWhere('product_warehouse_room_carton_id', 'like', '%' . $searchKey . '%');    

    $q->orWhere('product_supplier_id', 'like', '%' . $searchKey . '%');    

    $q->orWhere('product_purchase_quotation_id', 'like', '%' . $searchKey . '%');    

    $q->orWhere('code', 'like', '%' . $searchKey . '%');    

    $q->orWhere('reference', 'like', '%' . $searchKey . '%');    

    $q->orWhere('date', 'like', '%' . $searchKey . '%');    

    $q->orWhere('order_status', 'like', '%' . $searchKey . '%');    

    $q->orWhere('payment_status', 'like', '%' . $searchKey . '%');    

    $q->orWhere('subtotal', 'like', '%' . $searchKey . '%');    

    $q->orWhere('discount_type', 'like', '%' . $searchKey . '%');    

    $q->orWhere('discount_amount', 'like', '%' . $searchKey . '%');    

    $q->orWhere('calculated_discount_amount', 'like', '%' . $searchKey . '%');    

    $q->orWhere('other_charge_type', 'like', '%' . $searchKey . '%');    

    $q->orWhere('other_charge_percentage', 'like', '%' . $searchKey . '%');    

    $q->orWhere('other_charge_amount', 'like', '%' . $searchKey . '%');    

    $q->orWhere('round_off', 'like', '%' . $searchKey . '%');    

    $q->orWhere('total', 'like', '%' . $searchKey . '%');    

    $q->orWhere('note', 'like', '%' . $searchKey . '%');              

                });
            }

            if ($start_date && $end_date) {
                 if ($end_date > $start_date) {
                    $data->whereBetween('created_at', [$start_date . ' 00:00:00', $end_date . ' 23:59:59']);
                } elseif ($end_date == $start_date) {
                    $data->whereDate('created_at', $start_date);
                }
            }

            if ($status == 'trashed') {
                $data = $data->onlyTrashed();
            }

            if (request()->has('get_all') && (int)request()->input('get_all') === 1) {
                $data = $data
                    ->with($with)
                    ->select($fields)
                    ->where($condition)
                    ->where('status', $status)
                    ->limit($pageLimit)
                    ->orderBy($orderByColumn, $orderByType)
                    ->get();
                     return entityResponse($data);
            } else if ($status == 'trashed') {
                $data = $data
                    ->with($with)
                    ->select($fields)
                    ->where($condition)
                    ->orderBy($orderByColumn, $orderByType)
                    ->paginate($pageLimit);
            } else {
                $data = $data
                    ->with($with)
                    ->select($fields)
                    ->where($condition)
                    ->where('status', $status)
                    ->orderBy($orderByColumn, $orderByType)
                    ->paginate($pageLimit);
            }

            return entityResponse([
                ...$data->toArray(),
                "active_data_count" => self::$model::active()->count(),
                "inactive_data_count" => self::$model::inactive()->count(),
                "trashed_data_count" => self::$model::onlyTrashed()->count(),
            ]);

        } catch (\Exception $e) {
            return messageResponse($e->getMessage(), [], 500, 'server_error');
        }
    }
}