<?php

namespace Modules\Management\ProductManagement\Attribute\Database\Models;

use Illuminate\Database\Eloquent\Model as EloquentModel;

class AttributeOptionModel extends EloquentModel
{
    use \App\Tenancy\Concerns\BelongsToTenant;   // SaaS: rows belong to one shop

    protected $table = "attribute_options";
    protected $guarded = [];

    public function attribute()
    {
        return $this->belongsTo(Model::class, 'attribute_id');
    }

    public function products()
    {
        return $this->belongsToMany(
            \Modules\Management\ProductManagement\Product\Database\Models\Model::class,
            'product_attribute_options',
            'attribute_option_id',
            'product_id'
        );
    }
}
