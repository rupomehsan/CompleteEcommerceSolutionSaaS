<?php

namespace Modules\Management\ProductManagement\Product\Validations;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rule;

class DataStoreValidation extends FormRequest
{
    /**
     * Determine if the  is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }
    /**
     * validateError to make this request.
     */
    public function validateError($data)
    {
        $errorPayload =  $data->getMessages();
        return response(['status' => 'validation_error', 'errors' => $errorPayload], 422);
    }

    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException($this->validateError($validator->errors()));
        if ($this->wantsJson() || $this->ajax()) {
            throw new HttpResponseException($this->validateError($validator->errors()));
        }
        parent::failedValidation($validator);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'name'                  => 'required|sometimes',
            'description'           => 'nullable|sometimes',
            'image'                 => 'nullable|array',
            'image.*'               => 'nullable|image',
            'regular_price'         => 'required|sometimes',
            'sales_price'           => 'nullable|sometimes',
            'category_id'           => ['nullable', 'sometimes', tenant_exists('product_categories')],   // SaaS: own shop only
            'sku'                   => 'nullable|sometimes',
            'is_featured'           => 'nullable|sometimes',
            'quantity'              => 'nullable|sometimes',
            'status'                => ['sometimes', Rule::in(['active', 'inactive'])],
            'attribute_option_ids'  => 'nullable|array',
            'attribute_option_ids.*'=> 'nullable|integer',

            // Professional package: extra product details (the form only shows them to Pro shops)
            'short_description'      => 'nullable|sometimes|string|max:500',
            'tags'                   => 'nullable|sometimes',
            'video_url'              => 'nullable|sometimes|url|max:255',
            'weight'                 => 'nullable|sometimes|string|max:100',
            'size_chart'             => 'nullable|sometimes|string',
            'specification'          => 'nullable|sometimes|string',
            'warranty_policy'        => 'nullable|sometimes|string',
            'meta_title'             => 'nullable|sometimes|string|max:255',
            'meta_description'       => 'nullable|sometimes|string|max:500',
            'meta_keywords'          => 'nullable|sometimes|string|max:255',

            // Professional package: classification, measurements, fabric, costing, flags
            'brand_id'               => ['nullable', 'sometimes', tenant_exists('brands')],
            'model_id'               => ['nullable', 'sometimes', tenant_exists('product_models')],
            'unit_id'                => ['nullable', 'sometimes', tenant_exists('units')],
            'warranty_id'            => ['nullable', 'sometimes', tenant_exists('product_warranties')],
            'flag_id'                => ['nullable', 'sometimes', tenant_exists('flags')],
            'product_type'           => 'nullable|sometimes|string|max:100',
            'code'                   => 'nullable|sometimes|string|max:100',
            'contact_number'         => 'nullable|sometimes|string|max:60',
            'chest'                  => 'nullable|sometimes|string|max:100',
            'length'                 => 'nullable|sometimes|string|max:100',
            'sleeve'                 => 'nullable|sometimes|string|max:100',
            'waist'                  => 'nullable|sometimes|string|max:100',
            'size_ratio'             => 'nullable|sometimes|string|max:100',
            'fabrication'            => 'nullable|sometimes|string|max:1000',
            'fabrication_gsm_ounce'  => 'nullable|sometimes|string|max:100',
            'low_stock'              => 'nullable|sometimes|integer|min:0',
            'reward_points'          => 'nullable|sometimes|integer|min:0',
            'avg_cost_price'         => 'nullable|sometimes|numeric|min:0',
            'last_purchase_price'    => 'nullable|sometimes|numeric|min:0',
            'average_costing_price'  => 'nullable|sometimes|numeric|min:0',
            'has_variant'            => 'nullable|sometimes|boolean',
            'is_package'             => 'nullable|sometimes|boolean',
            'is_demo'                => 'nullable|sometimes|boolean',
            'is_product_qty_multiply'=> 'nullable|sometimes|boolean',
        ];
    }
}