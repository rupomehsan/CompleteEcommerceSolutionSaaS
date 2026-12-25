<?php

namespace Modules\Management\DeliveryManagement\DeliveryArea\Database\Models;

use Illuminate\Database\Eloquent\Model as EloquentModel;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Model extends EloquentModel
{
    use \App\Tenancy\Concerns\BelongsToTenant;   // SaaS: rows belong to one shop
    use \App\Support\BumpsShopCache;      // a change here drops the shop's read cache

    use HasFactory, SoftDeletes;

    protected $table = "delivery_areas";
    protected $guarded = [];
    // Money is decimal(12,2) in the database and a plain number in JSON
    protected $casts = [
        'delivery_charge' => 'float',
    ];

    protected static function booted()
    {
        static::created(function ($data) {
            $random_no = random_int(100, 999) . $data->id . random_int(100, 999);
            $slug = $data->title ?? $data->name ?? 'item';
            $slug = $slug . " " . $random_no;
            $data->slug = Str::slug($slug);
            if (strlen($data->slug) > 50) {
                $data->slug = substr($data->slug, strlen($data->slug) - 50, strlen($data->slug));
            }
            if (auth()->check()) {
                $data->creator = auth()->user()->id ?? null;
            }
            $data->save();
        });
    }

    public function scopeActive($q)
    {
        return $q->where('status', 'active');
    }

    public function scopeInactive($q)
    {
        return $q->where('status', 'inactive');
    }

    /**
     * The delivery area that covers a place. A blank division / district / station on an area means "any", so
     * "Inside Dhaka" (Dhaka › Dhaka) beats a catch-all "Outside Dhaka" (all blank) for an address in Dhaka.
     * The most specific area wins; null when no active area covers the place.
     */
    public static function match(?string $division, ?string $district, ?string $thana): ?self
    {
        $norm = fn ($v) => mb_strtolower(trim((string) $v));
        $want = ['division' => $norm($division), 'district' => $norm($district), 'thana' => $norm($thana)];
        $best = null;
        $bestScore = -1;

        foreach (self::query()->where('status', 'active')->orderBy('id')->get() as $area) {
            $score = 0;
            foreach ($want as $field => $value) {
                $have = $norm($area->{$field});
                if ($have === '') {
                    continue;
                }
                if ($have !== $value) {
                    continue 2;
                }
                $score++;
            }
            if ($score > $bestScore) {
                [$best, $bestScore] = [$area, $score];
            }
        }

        return $best;
    }

    /**
     * Every active division > district > station of this shop, with Bangla names: the places a delivery area can
     * be set for, and what the checkout offers.
     */
    public static function places(): array
    {
        $ns = 'Modules\\Management\\ConfigurationManagement\\';
        $division = $ns . 'Division\\Database\\Models\\Model';
        $district = $ns . 'District\\Database\\Models\\Model';
        $station  = $ns . 'Upazila\\Database\\Models\\Model';

        $stations  = $station::active()->orderBy('name')->get(['district_id', 'name', 'bn_name'])->groupBy('district_id');
        $districts = $district::active()->orderBy('name')->get(['id', 'division_id', 'name', 'bn_name'])->groupBy('division_id');

        return $division::active()->orderBy('name')->get(['id', 'name', 'bn_name'])->map(fn ($d) => [
            'name'      => $d->name,
            'bn'        => $d->bn_name ?: $d->name,
            'districts' => ($districts[$d->id] ?? collect())->map(fn ($x) => [
                'name'     => $x->name,
                'bn'       => $x->bn_name ?: $x->name,
                'stations' => ($stations[$x->id] ?? collect())->map(fn ($s) => ['name' => $s->name, 'bn' => $s->bn_name ?: $s->name])->values()->all(),
            ])->values()->all(),
        ])->filter(fn ($d) => $d['districts'])->values()->all();
    }

}
