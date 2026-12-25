<?php

namespace Modules\Management\CustomerManagement\Customer\Validations;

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
            // a customer made in the admin has no login; one who signed up on the storefront is a user with the Customer role
            'user_id' => ['nullable', 'sometimes', tenant_exists('users')],   // SaaS: own shop only
            'name' => 'nullable|string|max:120',
            'email' => 'nullable|email|max:150',
            'division' => 'nullable|string|max:100',
            'phone_number' => 'required | sometimes',
            'address' => 'required | sometimes',
            'district' => 'required | sometimes',
            'thana' => 'required | sometimes',
            'village' => 'required | sometimes',
            'total_orders' => 'required | sometimes',
            'total_spent' => 'required | sometimes',
            'lifetime_discount' => 'required | sometimes',
            'loyalty_points' => 'required | sometimes',
            'is_verified' => 'required | sometimes',
            'last_order_date' => 'required | sometimes',
            'status' => ['sometimes', Rule::in(['active', 'inactive'])],
        ];
    }
}