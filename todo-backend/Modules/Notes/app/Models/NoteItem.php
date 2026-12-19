<?php

namespace Modules\Notes\Models;

use Illuminate\Database\Eloquent\Attributes\UseFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Modules\Notes\Database\Factories\NoteItemFactory;

#[UseFactory(NoteItemFactory::class)]
class NoteItem extends Model
{
    /** @use HasFactory<NoteItemFactory> */
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = ['note_id', 'text', 'done', 'position'];
    protected function casts(): array {
        return ['done' => 'boolean'];
    }
    public function note(){
        return $this->belongsTo(Note::class);
    }
}
