<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ReviewRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'application_id' => ['nullable', 'exists:applications,id'],
            'content' => ['required', 'string', 'min:3'],
        ];
    }

    public function messages(): array
    {
        return [
            'content.required' => 'Напишите текст отзыва.',
            'content.min' => 'Отзыв слишком короткий.',
        ];
    }
}
