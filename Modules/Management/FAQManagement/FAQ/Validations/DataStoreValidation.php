<?php

namespace Modules\Management\FAQManagement\FAQ\Validations;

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
            'product_id' => ['nullable', tenant_exists('products')],   // SaaS: own shop only
            'question' => 'nullable',
            'answer' => 'nullable',
            'category' => 'nullable',
            'display_order' => 'nullable|integer',
            'is_active' => 'nullable',
            'view_count' => 'nullable|integer',
            'helpful_count' => 'nullable|integer',
            'status' => ['sometimes', Rule::in(['active', 'inactive'])],
        ];
    }
}