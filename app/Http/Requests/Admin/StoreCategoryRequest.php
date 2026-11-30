<?php

namespace App\Http\Requests\Admin;

use App\Models\Category;
use App\Support\CategoryIcon;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'type' => ['required', Rule::in(array_keys(Category::TYPES))],
            'slug' => ['required', 'string', 'max:255', Rule::unique('categories', 'slug')->where('type', $this->input('type'))],
            'icon' => ['nullable', Rule::in(array_keys(CategoryIcon::OPTIONS))],
            'is_active' => ['boolean'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'is_active' => $this->boolean('is_active'),
            'type' => $this->input('type', 'guide'),
        ]);
    }
}
