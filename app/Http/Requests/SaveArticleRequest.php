<?php

namespace App\Http\Requests;

use App\Models\Article;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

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
            'image' => [
                'nullable',
                'bail',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
                Rule::dimensions()->maxWidth(4096)->maxHeight(4096),
            ],
        ];
    }

    /** @return array{title: string, body: string} */
    public function articleFields(): array
    {
        return $this->safe()->only(['title', 'body']);
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Введите заголовок.',
            'title.max' => 'Заголовок должен содержать не больше 200 символов.',
            'body.required' => 'Введите текст статьи.',
            'body.max' => 'Текст должен содержать не больше 20 000 символов.',
            'image.image' => 'Выберите изображение в формате JPG, PNG или WebP.',
            'image.mimes' => 'Выберите изображение в формате JPG, PNG или WebP.',
            'image.max' => 'Размер файла должен быть не больше 2 МБ.',
            'image.dimensions' => 'Ширина и высота изображения должны быть не больше 4096 пикселей.',
            'image.uploaded' => 'Файл не загрузился. Выберите изображение размером до 2 МБ.',
        ];
    }
}
