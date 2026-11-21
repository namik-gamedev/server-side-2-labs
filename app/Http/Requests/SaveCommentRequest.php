<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SaveCommentRequest extends FormRequest
{
    public function rules(): array
    {
        return ['body' => ['required', 'string', 'max:3000']];
    }
}
