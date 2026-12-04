<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SaveArticleRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:200'],
            'body' => ['required', 'string', 'max:20000'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Введите заголовок.',
            'title.max' => 'Заголовок должен содержать не больше 200 символов.',
            'body.required' => 'Введите текст статьи.',
            'body.max' => 'Текст должен содержать не больше 20 000 символов.',
        ];
    }
}
