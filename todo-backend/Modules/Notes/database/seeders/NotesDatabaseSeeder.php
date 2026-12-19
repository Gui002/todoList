<?php

namespace Modules\Notes\Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Modules\Notes\Models\Folder;
use Modules\Notes\Models\Note;
use Modules\Notes\Models\NoteItem;
use Modules\Notes\Models\Tag;
use Modules\Notes\Database\Factories\FolderFactory;

class NotesDatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::first();

        $folders = Folder::factory(5)->for($user)->create();
        $tags    = Tag::factory(4)->for($user)->create();

        Note::factory(30)->for($user)
        ->state(fn () => ['folder_id' => $folders->random()->id])
        ->create()
        ->each(function (Note $note) use ($tags){
            $note->tags()->attach($tags->random(rand(0,2))->pluck('id'));
            NoteItem::factory(rand(0, 4))->for($note)->create();            
        });
    }
}
