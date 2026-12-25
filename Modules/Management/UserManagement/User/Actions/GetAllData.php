<?php

namespace Modules\Management\UserManagement\User\Actions;

class GetAllData
{
    static $model = \Modules\Management\UserManagement\User\Database\Models\Model::class;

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
            // Shared admin UI sends 'trashed' (generator convention); this module uses 'trased'.
            if ($status === 'trashed') {
                $status = 'trased';
            }
            $fields = request()->input('fields') ?? '*';

            $start_date = request()->input('start_date');
            $end_date = request()->input('end_date');
            
            // Log for debugging
            \Log::info('User GetAllData filter params', [
                'start_date' => $start_date,
                'end_date' => $end_date,
                'status' => $status,
            ]);

            $with = [
                'address',
                'socialLinks',
                'logs',
                'role'
            ];
            $condition = [];

            $data = self::$model::query();

            if (request()->has('search') && request()->input('search')) {
                $searchKey = request()->input('search');
                $data = $data->where(function ($q) use ($searchKey) {
                    $q->where('name', 'like', '%' . $searchKey . '%');

                    $q->orWhere('email', 'like', '%' . $searchKey . '%');

                    $q->orWhere('password', 'like', '%' . $searchKey . '%');

                    $q->orWhere('image', 'like', '%' . $searchKey . '%');

                    $q->orWhere('role_id', 'like', '%' . $searchKey . '%');
                });
            }

            if ($start_date && $end_date) {
                if ($start_date === $end_date) {
                    // Same day filter
                    $data = $data->whereDate('created_at', $start_date);
                } elseif ($end_date > $start_date) {
                    // Date range filter
                    $data = $data->whereBetween('created_at', [
                        $start_date . ' 00:00:00', 
                        $end_date . ' 23:59:59'
                    ]);
                }
            } elseif ($start_date) {
                // Only start date provided
                $data = $data->whereDate('created_at', '>=', $start_date);
            } elseif ($end_date) {
                // Only end date provided
                $data = $data->whereDate('created_at', '<=', $end_date);
            }

            if ($status == 'trased') {
                $data = $data->trased();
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
            } else if ($status == 'trased') {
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



            $trashedCount = self::$model::trased()->count();

            return entityResponse([
                ...$data->toArray(),
                "active_data_count" => self::$model::active()->count(),
                "inactive_data_count" => self::$model::inactive()->count(),
                "trased_data_count" => $trashedCount,
                "trashed_data_count" => $trashedCount,
            ]);
        } catch (\Exception $e) {
            return messageResponse($e->getMessage(), [], 500, 'server_error');
        }
    }
}
