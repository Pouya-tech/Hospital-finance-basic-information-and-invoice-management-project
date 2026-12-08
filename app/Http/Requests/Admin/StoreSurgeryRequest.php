<?php

namespace App\Http\Requests\Admin;


use Illuminate\Foundation\Http\FormRequest;

class StoreSurgeryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title'                   => ['required', 'string', 'max:255'],
            'base_price'              => ['required', 'numeric', 'min:0'],
            'surgeried_at'            => ['required', 'date'],
            'is_covered_by_insurance' => ['nullable', 'boolean'],
            'description'             => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required'        => 'عنوان جراحی الزامی است.',
            'base_price.required'   => 'هزینه جراحی الزامی است.',
            'base_price.numeric'    => 'هزینه جراحی باید عددی معتبر باشد.',
            'surgeried_at.required' => 'تاریخ و زمان انجام جراحی الزامی است.',
            'surgeried_at.date'     => 'فرمت تاریخ جراحی معتبر نیست.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'is_covered_by_insurance' => $this->boolean('is_covered_by_insurance'),
        ]);
    }
}