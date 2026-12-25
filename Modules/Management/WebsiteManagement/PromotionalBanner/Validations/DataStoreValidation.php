<?php

namespace Modules\Management\WebsiteManagement\PromotionalBanner\Validations;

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
            'title' => 'required | sometimes',
            'heading' => 'required | sometimes',
            'icon' => 'required | sometimes',
            'heading_color' => 'required | sometimes',
            'title_color' => 'required | sometimes',
            'description' => 'required | sometimes',
            'description_color' => 'required | sometimes',
            'url' => 'required | sometimes',
            'btn_text' => 'required | sometimes',
            'btn_text_color' => 'required | sometimes',
            'btn_bg_color' => 'required | sometimes',
            'background_color' => 'required | sometimes',
            'background_image' => 'required | sometimes',
            'product_image' => 'required | sometimes',
            'video_url' => 'required | sometimes',
            'started_at' => 'required | sometimes',
            'end_at' => 'required | sometimes',
            'time_bg_color' => 'required | sometimes',
            'time_font_color' => 'required | sometimes',
            'status' => ['sometimes', Rule::in(['active', 'inactive'])],
        ];
    }
}