<?php

namespace Modules\Notes\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Attributes\UseFactory;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Notes\Database\Factories\NoteFactory;
use Modules\Notes\Models\NoteItem;
use Modules\Notes\Models\Tag;
use Modules\Notes\Policies\NotePolicy;

#[UseFactory(NoteFactory::class)]
#[UsePolicy(NotePolicy::class)]
class Note extends Model
{
    /** @use HasFactory<NoteFactory> */
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = ['user_id', 'folder_id', 'title', 'body', 'color', 'is_pinned', 'due_at', 'archived_at'];

    public function folder(){
        return $this->belongsTo(Folder::class);
    }
    public function user(){
        return $this->belongsTo(User::class);
    }
    public function tags(){
        return $this->belongsToMany(Tag::class);
    }
    public function items(){
        return $this->hasMany(NoteItem::class)->orderBy('position');
    }
    public function scopeActive($q){
        return $q->whereNull('archived_at');
    }
    public function scopeArchived($q){
        return $q->whereNotNull('archived_at');
    }
}
