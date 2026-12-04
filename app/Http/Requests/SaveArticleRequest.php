<?php

namespace App\Http\Requests;

use App\Models\Article;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;

class SaveArticleRequest extends FormRequest
{
    public function authorize(): bool
    {
        $article = $this->route('article');

        return Gate::authorize($article ? 'update' : 'create', $article ?? Article::class)->allowed();
    }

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
