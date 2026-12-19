<?php

namespace Modules\Notes\Models;

use Illuminate\Database\Eloquent\Attributes\UseFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Notes\Database\Factories\FolderFactory;
use Modules\Notes\Models\Note;
use App\Models\User;

#[UseFactory(FolderFactory::class)]
class Folder extends Model
{
    /** @use HasFactory<FolderFactory> */

    use HasFactory, SoftDeletes;
    
    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = ['user_id', 'name', 'color', 'icon'];

    public function user(){
        return $this->belongsTo(User::class);
    }
    public function notes(){
        return $this->hasMany(Note::class);
    }
}
