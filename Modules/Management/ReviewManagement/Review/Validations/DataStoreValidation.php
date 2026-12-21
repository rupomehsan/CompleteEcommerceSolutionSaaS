<?php

namespace Modules\Management\ReviewManagement\Review\Validations;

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
            'order_id' => ['required', 'sometimes', tenant_exists('orders')],   // SaaS: own shop only
            'product_id' => ['required', 'sometimes', tenant_exists('products')],
            'customer_id' => ['required', 'sometimes', tenant_exists('customers')],
            'customer_name' => 'required | sometimes',
            'customer_location' => 'required | sometimes',
            'rating' => 'required | sometimes',
            'title' => 'required | sometimes',
            'review_text' => 'required | sometimes',
            'verified_purchase' => 'required | sometimes',
            'is_published' => 'required | sometimes',
            'is_featured' => 'required | sometimes',
            'helpful_count' => 'required | sometimes',
            'unhelpful_count' => 'required | sometimes',
            'admin_response' => 'required | sometimes',
            'admin_response_date' => 'required | sometimes',
            'status' => ['sometimes', Rule::in(['active', 'inactive'])],
        ];
    }
}