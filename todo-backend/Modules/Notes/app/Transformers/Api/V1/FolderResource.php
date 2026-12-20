<?php

namespace Modules\Notes\Transformers\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \Modules\Notes\Models\Folder
 */

class FolderResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        return [
            'id'          => $this->id,
            'name'        => $this->name,
            'color'       => $this->color,
            'icon'        => $this->icon,
            'notes_count' => $this->whenCounted('notes'),
            'created_at'  => $this->created_at,
            'updated_at'  => $this->updated_at
        ];
    }
}
