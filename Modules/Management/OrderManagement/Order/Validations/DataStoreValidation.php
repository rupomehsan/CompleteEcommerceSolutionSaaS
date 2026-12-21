<?php

namespace Modules\Management\OrderManagement\Order\Validations;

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
            'order_number'     => 'sometimes|nullable',
            'customer_name'    => 'sometimes|nullable',
            'customer_phone'   => 'sometimes|nullable',
            'customer_email'   => 'sometimes|nullable',
            'delivery_address' => 'sometimes|nullable',
            'delivery_area_id' => ['sometimes', 'nullable', tenant_exists('delivery_areas')],   // SaaS: own shop only
            'delivery_district'=> 'sometimes|nullable',
            'delivery_thana'   => 'sometimes|nullable',
            'delivery_village' => 'sometimes|nullable',
            'delivery_date'    => 'sometimes|nullable',
            'delivered_date'   => 'sometimes|nullable',
            'subtotal'         => 'sometimes|nullable',
            'shipping_charge'  => 'sometimes|nullable',
            'discount_amount'  => 'sometimes|nullable',
            'promo_code_used'  => 'sometimes|nullable',
            'total_amount'     => 'sometimes|nullable',
            'payment_method'   => 'sometimes|nullable',
            'payment_status'   => 'sometimes|nullable',
            'order_status'     => 'sometimes|nullable',
            'special_notes'    => 'sometimes|nullable',
            'admin_notes'      => 'sometimes|nullable',
            'ip_address'       => 'sometimes|nullable',
            'source'           => 'sometimes|nullable',
            'status' => ['sometimes', Rule::in(['active', 'inactive'])],
        ];
    }
}