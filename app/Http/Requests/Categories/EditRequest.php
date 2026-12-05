<?php

namespace App\Http\Requests\Categories;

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
            'title' => ['required', 'string', 'min:3', 'max:100'],
            'title_ru' => ['nullable', 'string', 'min:3', 'max:100'],
            'description' => ['nullable', 'string'],
            'description_ru' => ['nullable', 'string'],
            'status' => ['required', new Enum (Status::class)],
            'return_query' => ['nullable', 'string'],
        ];
    }

    public function attributes(): array{
        return [
            'title' => 'Title',
            'description' => 'Description',
            'status' => 'Status',
        ];
    }
}
