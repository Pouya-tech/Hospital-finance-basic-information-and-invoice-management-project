<?php

namespace App\Http\Requests\Admin;


use App\Models\Service;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ServiceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Route middleware controls administrator access.
    }

    protected function prepareForValidation(): void
    {
        // An unchecked checkbox is not included in the request.
        $this->mergeIfMissing(['is_active' => 0]);
    }

    public function rules(): array
    {
        $uniqueCode = Rule::unique('services', 'code');

        // Assumption: The {service} route parameter is bound to the Service model.
        $service = $this->route('service');

        if ($service instanceof Service) {
            $uniqueCode->ignore($service);
        }

        return [
            'title' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:255', $uniqueCode],
            'base_price' => ['required', 'integer', 'min:0'],
            'is_active' => ['required', 'boolean'],
            'description' => ['nullable', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'عنوان خدمت الزامی است.',
            'title.string' => 'عنوان خدمت باید متن باشد.',
            'title.max' => 'عنوان خدمت نباید بیشتر از ۲۵۵ کاراکتر باشد.',

            'code.required' => 'کد خدمت الزامی است.',
            'code.string' => 'کد خدمت باید متن باشد.',
            'code.max' => 'کد خدمت نباید بیشتر از ۲۵۵ کاراکتر باشد.',
            'code.unique' => 'این کد خدمت قبلاً ثبت شده است.',

            'base_price.required' => 'تعرفه پایه الزامی است.',
            'base_price.integer' => 'تعرفه پایه باید عدد صحیح باشد.',
            'base_price.min' => 'تعرفه پایه نمی‌تواند منفی باشد.',

            'is_active.boolean' => 'وضعیت خدمت معتبر نیست.',
            'description.string' => 'توضیحات باید متن باشد.',
        ];
    }
}