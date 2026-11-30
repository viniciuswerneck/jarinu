<?php

namespace App\Http\Requests;

use App\Models\Category;
use App\Models\Classified;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class ClassifiedRequest extends FormRequest
{
    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'min:5', 'max:120'],
            'category_id' => ['required', 'integer', Rule::exists(Category::class, 'id')->where('type', 'classified')->where('is_active', true)],
            'description' => ['required', 'string', 'min:10', 'max:5000'],
            'price' => ['nullable', 'numeric', 'min:0', 'max:99999999'],
            'neighborhood' => ['nullable', 'string', 'max:255'],
            'whatsapp' => ['nullable', 'required_without:phone', 'string', 'max:30'],
            'phone' => ['nullable', 'required_without:whatsapp', 'string', 'max:30'],
            'images' => ['nullable', 'array', 'max:'.Classified::MAX_IMAGES],
            'images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'remove_images' => ['nullable', 'array'],
            'remove_images.*' => ['integer'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $price = $this->input('price');

        if (is_string($price) && str_contains($price, ',')) {
            $this->merge(['price' => str_replace(['R$', ' ', '.', ','], ['', '', '', '.'], $price)]);
        }
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'title' => 'título',
            'category_id' => 'categoria',
            'description' => 'descrição',
            'price' => 'preço',
            'images' => 'fotos',
            'images.*' => 'foto',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'whatsapp.required_without' => 'Informe um WhatsApp ou telefone para contato.',
            'phone.required_without' => 'Informe um WhatsApp ou telefone para contato.',
        ];
    }

    /**
     * @return array<int, callable>
     */
    public function after(): array
    {
        return [
            function (Validator $validator) {
                $classified = $this->route('classified');
                $existing = $classified instanceof Classified
                    ? $classified->images()->whereNotIn('id', $this->input('remove_images', []))->count()
                    : 0;

                if ($existing + count($this->file('images', [])) > Classified::MAX_IMAGES) {
                    $validator->errors()->add('images', 'Cada anúncio pode ter no máximo '.Classified::MAX_IMAGES.' fotos.');
                }
            },
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function classifiedAttributes(): array
    {
        return $this->safe()->except(['images', 'remove_images']);
    }
}
