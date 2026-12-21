<?php

namespace Modules\Management\ProductManagement\Attribute\Validations;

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
            'name'                     => 'required|sometimes',
            'description'              => 'nullable|sometimes',
            'display_order'            => 'nullable|integer|sometimes',
            'is_active'                => 'nullable|sometimes',
            'status'                   => ['sometimes', Rule::in(['active', 'inactive'])],
            'options'                  => 'nullable|array',
            'options.*.option_value'   => 'required|string|max:255',
            'options.*.color_code'     => 'nullable|string|max:50',
            'options.*.is_active'      => ['nullable', Rule::in(['yes', 'no'])],
            'options.*.id'             => 'nullable|integer',
        ];
    }
}