<?php

namespace Modules\Notes\Policies;

use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;
use Modules\Notes\Models\Note;

class NotePolicy
{
    use HandlesAuthorization;

    /**
     * Create a new policy instance.
     */
    public function __construct() {}

    public function view(User $user, Note $note):bool {
        return $user->id === $note->user_id;
    }
    public function update(User $user, Note $note):bool {
        return $user->id === $note->user_id;
    }
    public function delete(User $user, Note $note):bool {
        return $user->id === $note->user_id;
    }
    public function restore(User $user, Note $note):bool {
        return $user->id === $note->user_id;
    }
    public function forceDelete(User $user, Note $note):bool {
        return $user->id === $note->user_id;
    }
}
