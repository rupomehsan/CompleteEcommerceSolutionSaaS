<?php

namespace Modules\Management\DeliveryManagement\DeliveryArea\Validations;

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
            'area_name' => 'required | sometimes',
            'division' => 'nullable|sometimes|string|max:100',
            'district' => 'nullable|sometimes|string|max:100',
            'thana' => 'nullable|sometimes|string|max:100',
            'delivery_days' => 'nullable|sometimes|integer|min:0',
            'delivery_charge' => 'required | sometimes',
            'is_available' => 'nullable|sometimes',
            'cod_available' => 'nullable|sometimes',
            'status' => ['sometimes', Rule::in(['active', 'inactive'])],
        ];
    }
}