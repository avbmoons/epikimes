<?php

namespace App\Http\Requests\Items;

use App\Enums\Currency;
use App\Enums\Palette;
use App\Enums\Status;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class EditRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'color_ids' => ['required', 'array'],
            'color_ids.*' => ['exists:colors,id'],
            'title' => ['required', 'string', 'min:3', 'max:100'],
            'title_ru' => ['nullable', 'string', 'min:3', 'max:100'],
            'description' => ['nullable', 'string'],
            'description_ru' => ['nullable', 'string'],
            'palette' => ['required', new Enum(Palette::class)],
            'size' => ['nullable', 'string'],
            'currency' => ['required', new Enum(Currency::class)],
            //'cost' => ['required','numeric', 'min:0'],
            'cost' => ['nullable','numeric', 'min:0'],
            'year' => ['required', 'integer', 'min:1900', 'max:' . date('Y')],
            'file_path' => ['nullable', 'string'],
            'category_id'=> ['required', 'integer'],
            'is_new' => ['sometimes'],
            'status' => ['required', new Enum(Status::class)],

            'image' => ['nullable'],    // 'image', 'mimes:jpeg,png,ipg,gif', 'max:4096'],
            'new_images' => ['nullable', 'array'],
            'new_images.*' => ['image', 'mimes:jpeg,png,jpg,gif,webp,pdf', 'max:5120'], //'max:5120'
            'existing_images' => ['nullable', 'array'],
            'existing_images.*' => ['string'],
            'delete_images' => ['nullable', 'array'],
            'delete_images.*' => ['integer'],
            'main_image' => ['nullable', 'string'],
            'return_query' => ['nullable', 'string'],
        ];
    }

    public function getColorIds(): array
    {
        return (array) ($this->validated('color_ids'));
    }

    public function attributes(): array{
        return [
            'title' => 'Title',
            'description' => 'Description',
            'palette' => 'Palette',
            'size' => 'Size',
            'year' => 'Year',
            'category_id' => 'Category',
            'status' => 'Status',
        ];
    }
}
