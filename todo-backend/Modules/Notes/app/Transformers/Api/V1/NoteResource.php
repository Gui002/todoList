<?php

namespace Modules\Notes\Transformers\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \Modules\Notes\Models\Folder
 */

class NoteResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        return [
            'id'          => $this->id,
            'title'       => $this->title,
            'body'        => $this->body,
            'is_pinned'   => $this->is_pinned,
            'due_at'      => $this->due_at,
            'archived_at' => $this->archived_at,
            'deleted_at'  => $this->deleted_at,
            'folder_id'   => $this->folder_id,
            'folder'      => FolderResource::make($this->whenLoaded('folder')),
            'tags'        => TagResource::collection($this->whenLoaded('tags')),
            'items'       => $this->whenLoaded('items', fn () => $this->items->map(fn ($i) => [
                'id' => $i->id, 'text' => $i->text, 'done' => $i->done, 'position' => $i->position,
            ])),
            'created_at'  => $this->created_at,
            'updated_at'  => $this->updated_at,
        ];
    }
}
