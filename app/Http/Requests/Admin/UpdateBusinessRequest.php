<?php

namespace App\Http\Requests\Admin;

use App\Enums\BusinessStatus;
use App\Http\Requests\UpdateBusinessProfileRequest;
use App\Models\Category;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Validation\Rule;

class UpdateBusinessRequest extends UpdateBusinessProfileRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            ...parent::rules(),
            'category_id' => ['nullable', 'integer', Rule::exists(Category::class, 'id')->where('type', 'guide')],
            'status' => ['required', Rule::enum(BusinessStatus::class)],
        ];
    }
}
