<?php

namespace App\Http\Requests;

use App\Enums\BusinessPostStatus;
use App\Enums\BusinessPostType;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateBusinessPostRequest extends FormRequest
{
    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'body' => ['required', 'string', 'max:5000'],
            'type' => ['required', Rule::enum(BusinessPostType::class)],
            'status' => ['nullable', Rule::enum(BusinessPostStatus::class)],
            'published_at' => ['nullable', 'date'],
        ];
    }
}
