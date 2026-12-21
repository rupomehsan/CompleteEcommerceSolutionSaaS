<?php

namespace Modules\Management\CMSManagement\HeroSection\Validations;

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
            'heading' => 'nullable',
            'subheading' => 'nullable',
            'description' => 'nullable',
            'button_text' => 'nullable',
            'button_link' => 'nullable',
            'background_image' => 'nullable',
            'image_alt_text' => 'nullable',
            'text_color' => 'nullable',
            'background_color' => 'nullable',
            'is_active' => 'nullable',
            'display_order' => 'nullable|integer',
            'type' => ['sometimes', Rule::in(['image', 'video'])],
            'video_url' => 'sometimes|nullable|max:500',
            'status' => ['sometimes', Rule::in(['active', 'inactive'])],
        ];
    }
}