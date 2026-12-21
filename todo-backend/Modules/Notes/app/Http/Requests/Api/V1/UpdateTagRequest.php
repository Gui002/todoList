<?php

namespace Modules\Notes\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateTagRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'name' =>['sometimes','required', 'string', 'max:50',
                        Rule::unique('tags', 'name')->where('user_id', $this->user()->id)->ignore($this->route('tag'))
                     ],
            'color' => ['sometimes', 'string', 'in:green, orange, gray, blue, red, purple']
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
