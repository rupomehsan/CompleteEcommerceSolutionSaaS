<?php

namespace Modules\Management\OrderManagement\OrderExchange\Validations;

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
            'exchange_no' => 'required | sometimes',
            'order_id' => 'required | sometimes',
            'order_return_id' => 'required | sometimes',
            'old_product_id' => 'required | sometimes',
            'new_product_id' => 'required | sometimes',
            'customer_name' => 'required | sometimes',
            'customer_phone' => 'required | sometimes',
            'exchange_status' => 'required | sometimes',
            'exchange_date' => 'required | sometimes',
            'price_difference' => 'required | sometimes',
            'reason' => 'required | sometimes',
            'note' => 'required | sometimes',
            'status' => ['sometimes', Rule::in(['active', 'inactive'])],
        ];
    }
}