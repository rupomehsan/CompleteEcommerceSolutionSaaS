<?php

namespace Modules\Management\InventoryManagement\ProductPurchaseOrder\Validations;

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
            'product_warehouse_id' => 'required | sometimes',
            'product_warehouse_room_id' => 'required | sometimes',
            'product_warehouse_room_carton_id' => 'required | sometimes',
            'product_supplier_id' => 'required | sometimes',
            'product_purchase_quotation_id' => 'required | sometimes',
            'code' => 'required | sometimes',
            'reference' => 'required | sometimes',
            'date' => 'required | sometimes',
            'order_status' => 'required | sometimes',
            'payment_status' => 'required | sometimes',
            'subtotal' => 'required | sometimes',
            'discount_type' => 'required | sometimes',
            'discount_amount' => 'required | sometimes',
            'calculated_discount_amount' => 'required | sometimes',
            'other_charge_type' => 'required | sometimes',
            'other_charge_percentage' => 'required | sometimes',
            'other_charge_amount' => 'required | sometimes',
            'round_off' => 'required | sometimes',
            'total' => 'required | sometimes',
            'note' => 'required | sometimes',
            'status' => ['sometimes', Rule::in(['active', 'inactive'])],
        ];
    }
}