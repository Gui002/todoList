<?php

namespace Modules\Notes\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Attributes\UseFactory;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Modules\Notes\Database\Factories\TagFactory;
use Modules\Notes\Policies\TagPolicy;

#[UseFactory(TagFactory::class)]
#[UsePolicy(TagPolicy::class)]
class Tag extends Model
{
    /** @use HasFactory<TagFactory> */
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = ['user_id', 'name', 'color'];
    public function user(){
        return $this->belongsTo(User::class);
    }
    public function notes(){
        return $this->belongsToMany(Note::class);
    }
}
