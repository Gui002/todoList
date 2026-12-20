<?php

namespace Modules\Notes\Policies;

use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;
use Modules\Notes\Models\Folder;
use Pest\Concerns\Retrievable;

class FolderPolicy
{
    use HandlesAuthorization;

    /**
     * Create a new policy instance.
     */
    public function __construct() {}

    public function view(User $user, Folder $folder): bool
     {
        return $user->id === $folder->user_id;
     }
    public function update(User $user, Folder $folder): bool
     {
        return $user->id === $folder->user_id;
     }
    public function delete(User $user, Folder $folder): bool
     {
        return $user->id === $folder->user_id;
     }
}
