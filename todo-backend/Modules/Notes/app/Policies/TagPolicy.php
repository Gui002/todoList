<?php

namespace Modules\Notes\Policies;

use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;
use Modules\Notes\Models\Tag;

class TagPolicy
{
    use HandlesAuthorization;

    /**
     * Create a new policy instance.
     */
    public function __construct() {}

      public function view(User $user, Tag $note):bool {
        return $user->id === $note->user_id;
    }
    public function update(User $user, Tag $tag):bool {
        return $user->id === $tag->user_id;
    }
    public function delete(User $user, Tag $tag):bool {
        return $user->id === $tag->user_id;
    }
    public function restore(User $user, Tag $tag):bool {
        return $user->id === $tag->user_id;
    }
    public function forceDelete(User $user, Tag $tag):bool {
        return $user->id === $tag->user_id;
    }
}
