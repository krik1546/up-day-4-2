<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ApplicationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'room_id' => ['required', 'exists:rooms,id'],
            'start_time' => ['required', 'date'],
            'payment_method' => ['required', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'room_id.required' => 'Выберите помещение.',
            'start_time.required' => 'Укажите дату и время начала конференции.',
            'payment_method.required' => 'Выберите способ оплаты.',
        ];
    }
}
