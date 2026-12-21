<?php

namespace Modules\Notes\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;

class StoreFolderRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'color' => ['sometime', 'string', 'in:blue, red, yellow, purple, brown, green, pink'],
            'icon' => ['nullable', 'string', 'max:30']
        ];
    }

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }
}
