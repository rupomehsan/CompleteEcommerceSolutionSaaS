<?php

namespace Modules\Management\Dashboard\Actions;

use App\Support\CurrentPackage;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Dashboard data for the admin panel (resources/js/backend/Views/Management/Dashboard).
 *
 * Add a module to the dashboard by listing its model in $models; add the key
 * to $trend to plot it on the growth chart. Each metric is computed on its
 * own, so a module whose table doesn't exist yet is skipped (returns null)
 * instead of breaking the whole response.
 */
class GetAllDashboardData
{
    /** @var array<string, class-string> key => Eloquent model */
    protected static array $models = [
        'orders'          => \Modules\Management\OrderManagement\Order\Database\Models\Model::class,
        'products'        => \Modules\Management\ProductManagement\Product\Database\Models\Model::class,
        'customers'       => \Modules\Management\CustomerManagement\Customer\Database\Models\Model::class,
        'users'           => \Modules\Management\UserManagement\User\Database\Models\Model::class,
        'roles'           => \Modules\Management\UserManagement\Role\Database\Models\Model::class,
        'blogs'           => \Modules\Management\BlogManagement\Blog\Database\Models\Model::class,
        'blog_categories' => \Modules\Management\BlogManagement\BlogCategory\Database\Models\Model::class,
        'blog_tags'       => \Modules\Management\BlogManagement\BlogTag\Database\Models\Model::class,
        'blog_writers'    => \Modules\Management\BlogManagement\BlogWriter\Database\Models\Model::class,
    ];

    /**
     * @var array<string, string> key => view permission of the module. A key
     * whose module is closed in the current package (config/packages.php) is
     * left out of the response, so its card and chart line disappear.
     */
    protected static array $permissions = [
        'orders'          => 'order-view',
        'products'        => 'product-view',
        'customers'       => 'customer-view',
        'users'           => 'user-view',
        'roles'           => 'role-view',
        'blogs'           => 'blog-view',
        'blog_categories' => 'blog-category-view',
        'blog_tags'       => 'blog-tag-view',
        'blog_writers'    => 'blog-writer-view',
    ];

    /** @var string[] keys from $models plotted as "new records per month" */
    protected static array $trend = ['orders', 'users', 'blogs'];

    /** Size of the comparison window for the KPI trend badges. */
    protected const PERIOD_DAYS = 30;

    protected const TREND_MONTHS = 12;

    protected const RECENT_USERS = 6;

    public static function execute()
    {
        try {
            $now = Carbon::now();

            // the counts are the same for everyone in the shop and cost ~40 queries: cached for a minute (ShopCache)
            $board = \App\Support\ShopCache::remember('admin-dashboard', 60, function () use ($now) {
                $stats = [];
                foreach (self::$models as $key => $model) {
                    if (self::isOpen($key)) {
                        $stats[$key] = self::summarise($model, $now);
                    }
                }

                return [
                    'stats'        => $stats,
                    'trend'        => self::trend($now),
                    'user_status'  => self::statusBreakdown(self::$models['users'] ?? null),
                    'recent_users' => self::recentUsers(),
                ];
            });

            return entityResponse($board + [
                'system'       => [
                    'app_name'    => config('app.name'),
                    'environment' => app()->environment(),
                    'debug'       => (bool) config('app.debug'),
                    'laravel'     => app()->version(),
                    'php'         => PHP_VERSION,
                    'timezone'    => config('app.timezone'),
                    'server_time' => $now->toIso8601String(),
                ],
            ]);
        } catch (\Exception $e) {
            return messageResponse($e->getMessage(), [], 500, 'server_error');
        }
    }

    /**
     * Totals for one model in a single query: all rows, rows created in the
     * last period, rows created in the period before, and active rows.
     */
    protected static function summarise(string $model, Carbon $now): ?array
    {
        $table = self::tableFor($model);
        if (!$table) {
            return null;
        }

        try {
            $hasCreatedAt = Schema::hasColumn($table, 'created_at');
            $hasStatus = Schema::hasColumn($table, 'status');

            $select = ['COUNT(*) as total'];
            $bindings = [];

            if ($hasCreatedAt) {
                $currentStart = $now->copy()->subDays(self::PERIOD_DAYS);
                $previousStart = $now->copy()->subDays(self::PERIOD_DAYS * 2);
                $select[] = 'SUM(CASE WHEN created_at >= ? THEN 1 ELSE 0 END) as current_period';
                $select[] = 'SUM(CASE WHEN created_at >= ? AND created_at < ? THEN 1 ELSE 0 END) as previous_period';
                array_push($bindings, $currentStart, $previousStart, $currentStart);
            }

            if ($hasStatus) {
                $select[] = 'SUM(CASE WHEN status = ? THEN 1 ELSE 0 END) as active';
                $bindings[] = 'active';
            }

            $row = $model::query()->toBase()->selectRaw(implode(', ', $select), $bindings)->first();

            return [
                'total'           => (int) ($row->total ?? 0),
                'current_period'  => (int) ($row->current_period ?? 0),
                'previous_period' => (int) ($row->previous_period ?? 0),
                'active'          => $hasStatus ? (int) ($row->active ?? 0) : null,
            ];
        } catch (\Throwable $e) {
            report($e);
            return null;
        }
    }

    /** Monthly counts of newly created records for the keys in $trend. */
    protected static function trend(Carbon $now): array
    {
        $start = $now->copy()->startOfMonth()->subMonths(self::TREND_MONTHS - 1);

        $periods = [];
        $labels = [];
        for ($i = 0; $i < self::TREND_MONTHS; $i++) {
            $month = $start->copy()->addMonths($i);
            $periods[] = $month->format('Y-m');
            $labels[] = $month->format('M');
        }

        $series = [];
        foreach (self::$trend as $key) {
            if (!self::isOpen($key)) {
                continue;
            }

            $model = self::$models[$key] ?? null;
            $table = $model ? self::tableFor($model) : null;
            if (!$table || !Schema::hasColumn($table, 'created_at')) {
                continue;
            }

            try {
                $expression = self::monthExpression($model);
                $counts = $model::query()
                    ->toBase()
                    ->where('created_at', '>=', $start)
                    ->selectRaw("{$expression} as period, COUNT(*) as aggregate")
                    ->groupBy(DB::raw($expression))
                    ->pluck('aggregate', 'period');

                $series[$key] = array_map(fn ($period) => (int) ($counts[$period] ?? 0), $periods);
            } catch (\Throwable $e) {
                report($e);
            }
        }

        return ['labels' => $labels, 'periods' => $periods, 'series' => $series];
    }

    /** Active / inactive / trashed split for a model with a status column. */
    protected static function statusBreakdown(?string $model): ?array
    {
        $table = $model ? self::tableFor($model) : null;
        if (!$table || !Schema::hasColumn($table, 'status')) {
            return null;
        }

        try {
            $softDeletes = in_array(SoftDeletes::class, class_uses_recursive($model), true);

            return [
                'active'   => $model::query()->where('status', 'active')->count(),
                'inactive' => $model::query()->where('status', '!=', 'active')->count(),
                'trashed'  => $softDeletes ? $model::onlyTrashed()->count() : 0,
            ];
        } catch (\Throwable $e) {
            report($e);
            return null;
        }
    }

    /** Latest accounts for the "Recent users" table. */
    protected static function recentUsers(): array
    {
        $model = self::$models['users'] ?? null;
        $table = $model ? self::tableFor($model) : null;
        if (!$table) {
            return [];
        }

        try {
            $columns = array_values(array_filter(
                ['id', 'name', 'email', 'image', 'slug', 'status', 'role_id', 'created_at'],
                fn ($column) => Schema::hasColumn($table, $column)
            ));

            $query = $model::query()->select($columns)->latest('id')->limit(self::RECENT_USERS);
            if (in_array('role_id', $columns, true) && method_exists($model, 'role')) {
                $query->with('role:id,name');
            }

            return $query->get()->map(fn ($user) => [
                'id'         => $user->id,
                'name'       => $user->name,
                'email'      => $user->email,
                'image'      => $user->image,
                'slug'       => $user->slug,
                'status'     => $user->status,
                'role'       => $user->relationLoaded('role') ? optional($user->role)->name : null,
                'created_at' => optional($user->created_at)->toIso8601String(),
            ])->all();
        } catch (\Throwable $e) {
            report($e);
            return [];
        }
    }

    /** Is this dashboard key's module open in the current package? */
    protected static function isOpen(string $key): bool
    {
        $permission = self::$permissions[$key] ?? null;

        return $permission === null || CurrentPackage::allows($permission);
    }

    /** Table name for a model, or null when the class or table is missing. */
    protected static function tableFor(string $model): ?string
    {
        static $cache = [];

        if (array_key_exists($model, $cache)) {
            return $cache[$model];
        }

        try {
            $table = class_exists($model) ? (new $model())->getTable() : null;
            return $cache[$model] = ($table && Schema::hasTable($table)) ? $table : null;
        } catch (\Throwable $e) {
            return $cache[$model] = null;
        }
    }

    /** "YYYY-MM" expression for the model's database driver. */
    protected static function monthExpression(string $model, string $column = 'created_at'): string
    {
        $driver = (new $model())->getConnection()->getDriverName();

        return match ($driver) {
            'sqlite' => "strftime('%Y-%m', {$column})",
            'pgsql'  => "to_char({$column}, 'YYYY-MM')",
            'sqlsrv' => "FORMAT({$column}, 'yyyy-MM')",
            default  => "DATE_FORMAT({$column}, '%Y-%m')",
        };
    }
}
