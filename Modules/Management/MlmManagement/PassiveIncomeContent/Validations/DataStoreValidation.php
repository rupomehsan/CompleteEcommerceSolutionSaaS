<?php

namespace Modules\Management\MlmManagement\PassiveIncomeContent\Validations;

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
            'header_title' => 'required | sometimes',
            'header_subtitle' => 'required | sometimes',
            'intro_text' => 'required | sometimes',
            'what_is_title' => 'required | sometimes',
            'what_is_text' => 'required | sometimes',
            'how_title' => 'required | sometimes',
            'how_text' => 'required | sometimes',
            'seller_code_title' => 'required | sometimes',
            'seller_code_text' => 'required | sometimes',
            'why_title' => 'required | sometimes',
            'why_text' => 'required | sometimes',
            'commission_title' => 'required | sometimes',
            'commission_table_html' => 'required | sometimes',
            'conclusion_text' => 'required | sometimes',
            'terms_title' => 'required | sometimes',
            'terms_html' => 'required | sometimes',
            'status' => ['sometimes', Rule::in(['active', 'inactive'])],
        ];
    }
}