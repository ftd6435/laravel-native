<?php

namespace App\Requests\Post;

use App\Core\FormRequest;

class StorePostRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'title' => 'required|string|min:3',
            'content' => 'nullable|string|min:10',
            'image' => 'nullable|mimes:jpeg,jpg,png|max:1024',
            'category_id' => 'required|integer|exists:categories,id',
        ];
    }
}
