<?php

namespace App\Requests\Category;

use App\Core\FormRequest;

class StoreCategoryRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'name' => 'required|string|min:2|unique:categories,name',
        ];
    }
}
