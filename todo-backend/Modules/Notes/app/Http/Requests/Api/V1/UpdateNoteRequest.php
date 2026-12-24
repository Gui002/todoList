<?php

namespace Modules\Notes\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateNoteRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
      public function rules(): array
    {
        $userId = $this->user()->id;
        return [
            'title'      => ['sometimes','required', 'string', 'max:100'],
            'body'       => ['nullable','string', 'max:20000'],
            'color'      => ['sometimes', 'string', 'in:yellow, pink, blue, green, purple, orange'],
            'is_pinned'  => ['sometimes', 'boolean'],
            'due_at'     => ['nullable', 'date'],
            'folder_id'  => ['nullable', Rule::exists('folders', 'id')
                             ->where('user_id', $userId)
                             ->whereNull('deleted_at')      
                            ],
            'tag_ids'     => ['sometimes', 'array'],
            'tag_ids.*' => ['integer', Rule::exists('tags', 'id')->where('user_id', $userId)]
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
