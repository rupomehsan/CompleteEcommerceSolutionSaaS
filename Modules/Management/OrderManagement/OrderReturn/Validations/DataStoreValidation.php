<?php

namespace Modules\Management\OrderManagement\OrderReturn\Validations;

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
            'return_no' => 'required | sometimes',
            'order_id' => 'required | sometimes',
            'customer_name' => 'required | sometimes',
            'customer_phone' => 'required | sometimes',
            'reason' => 'required | sometimes',
            'return_status' => 'required | sometimes',
            'return_date' => 'required | sometimes',
            'quantity' => 'required | sometimes',
            'return_amount' => 'required | sometimes',
            'pickup_address' => 'required | sometimes',
            'items_note' => 'required | sometimes',
            'admin_note' => 'required | sometimes',
            'status' => ['sometimes', Rule::in(['active', 'inactive'])],
        ];
    }
}