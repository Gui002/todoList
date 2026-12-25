<?php

use App\Models\User;
use Laravel\Passport\Passport;
use Modules\Notes\Models\Note;
use Modules\Notes\Models\Folder;
use Modules\Notes\Models\Tag;

const TODOS_SCOPES = ['notes:read', 'notes:write'];

function makeNote(User $user, array $attrs = []): Note
{
    return Note::factory()->create(array_merge(['user_id' => $user->id], $attrs));
}

beforeEach(function () {
    $this->user = User::factory()->create();
});

it('bloqueia a lista de notas sem token', function () {
    $this->getJson('/api/v1/notes')->assertUnauthorized();
});

it('lista só as notas do próprio utilizador', function () {
    makeNote($this->user);
    makeNote($this->user);
    makeNote(User::factory()->create()); // nota de outro utilizador

    Passport::actingAs($this->user, TODOS_SCOPES);

    $this->getJson('/api/v1/notes')
        ->assertOk()
        ->assertJsonCount(2, 'data');
});

it('cria uma nota', function () {
    Passport::actingAs($this->user, TODOS_SCOPES);

    $this->postJson('/api/v1/notes', [
        'title' => 'Comprar pão',
        'body'  => 'Antes das 18h',
        'color' => 'pink',
    ])->assertCreated();

    $this->assertDatabaseHas('notes', [
        'title'   => 'Comprar pão',
        'user_id' => $this->user->id,
    ]);
});

it('exige título ao criar uma nota', function () {
    Passport::actingAs($this->user, TODOS_SCOPES);

    $this->postJson('/api/v1/notes', ['body' => 'sem título'])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['title']);
});

it('recusa criar nota com token sem o scope notes:write', function () {
    Passport::actingAs($this->user, ['notes:read']);

    $this->postJson('/api/v1/notes', ['title' => 'Teste'])->assertForbidden();
});

it('arquiva uma nota e tira-a da lista normal', function () {
    $note = makeNote($this->user);
    Passport::actingAs($this->user, TODOS_SCOPES);

    $this->postJson("/api/v1/notes/{$note->id}/archive")->assertSuccessful();

    expect($note->fresh()->archived_at)->not->toBeNull();

    $this->getJson('/api/v1/notes')->assertJsonCount(0, 'data');
});

it('manda para o lixo e restaura uma nota', function () {
    $note = makeNote($this->user);
    Passport::actingAs($this->user, TODOS_SCOPES);

    $this->deleteJson("/api/v1/notes/{$note->id}")->assertSuccessful();
    $this->assertSoftDeleted('notes', ['id' => $note->id]);

    $this->postJson("/api/v1/notes/{$note->id}/restore")->assertSuccessful();
    $this->assertNotSoftDeleted('notes', ['id' => $note->id]);
});

it('apaga definitivamente uma nota', function () {
    $note = makeNote($this->user);
    Passport::actingAs($this->user, TODOS_SCOPES);

    $this->deleteJson("/api/v1/notes/{$note->id}")->assertSuccessful();
    $this->deleteJson("/api/v1/notes/{$note->id}/force")->assertSuccessful();

    $this->assertDatabaseMissing('notes', ['id' => $note->id]);
});

it('não deixa ver a nota de outro utilizador', function () {
    $nota = makeNote(User::factory()->create());
    Passport::actingAs($this->user, TODOS_SCOPES);

    $this->getJson("/api/v1/notes/{$nota->id}")->assertForbidden();
});

function makeFolder(User $user): Folder
{
    return Folder::factory()->create(['user_id' => $user->id]);
}

function makeTag(User $user): Tag
{
    return Tag::factory()->create(['user_id' => $user->id]);
}

// ---------- Notas de outro utilizador ----------

it('recusa operações sobre a nota de outro utilizador', function (string $method, string $suffix) {
    $nota = makeNote(User::factory()->create());
    Passport::actingAs($this->user, TODOS_SCOPES);

    $this->json($method, "/api/v1/notes/{$nota->id}{$suffix}", ['title' => 'invadida'])
        ->assertForbidden();

    // Nada mudou: a nota continua lá, não está no lixo e o título é o original
    $this->assertDatabaseHas('notes', ['id' => $nota->id, 'title' => $nota->title, 'deleted_at' => null]);
})->with([
    'ver'               => ['GET', ''],
    'editar'            => ['PATCH', ''],
    'apagar'            => ['DELETE', ''],
    'arquivar'          => ['POST', '/archive'],
    'desarquivar'       => ['POST', '/unarchive'],
    'apagar definitivo' => ['DELETE', '/force'],
]);

it('recusa restaurar a nota apagada de outro utilizador', function () {
    $nota = makeNote(User::factory()->create());
    $nota->delete(); // vai para o lixo do outro utilizador
    Passport::actingAs($this->user, TODOS_SCOPES);

    $this->postJson("/api/v1/notes/{$nota->id}/restore")->assertForbidden();
    $this->assertSoftDeleted('notes', ['id' => $nota->id]);
});

// ---------- Pastas e etiquetas de outro utilizador ----------

it('não deixa criar uma nota na pasta de outro utilizador', function () {
    $pastaAlheia = makeFolder(User::factory()->create());
    Passport::actingAs($this->user, TODOS_SCOPES);

    $this->postJson('/api/v1/notes', ['title' => 'Teste', 'folder_id' => $pastaAlheia->id])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['folder_id']);
});

it('não deixa mover a minha nota para a pasta de outro utilizador', function () {
    $nota = makeNote($this->user);
    $pastaAlheia = makeFolder(User::factory()->create());
    Passport::actingAs($this->user, TODOS_SCOPES);

    $this->patchJson("/api/v1/notes/{$nota->id}", ['folder_id' => $pastaAlheia->id])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['folder_id']);
});

it('não deixa associar etiquetas de outro utilizador', function () {
    $etiquetaAlheia = makeTag(User::factory()->create());
    Passport::actingAs($this->user, TODOS_SCOPES);

    $this->postJson('/api/v1/notes', ['title' => 'Teste', 'tag_ids' => [$etiquetaAlheia->id]])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['tag_ids.0']);
});

// ---------- O dono vem do token, não do pedido ----------

it('ignora um user_id enviado no pedido', function () {
    $outro = User::factory()->create();
    Passport::actingAs($this->user, TODOS_SCOPES);

    $this->postJson('/api/v1/notes', ['title' => 'Minha', 'user_id' => $outro->id])
        ->assertCreated();

    $this->assertDatabaseHas('notes', ['title' => 'Minha', 'user_id' => $this->user->id]);
    $this->assertDatabaseMissing('notes', ['title' => 'Minha', 'user_id' => $outro->id]);
});

// ---------- Pastas e etiquetas: acesso ao que não é meu ----------

it('recusa ver e apagar a pasta de outro utilizador', function () {
    $pasta = makeFolder(User::factory()->create());
    Passport::actingAs($this->user, [...TODOS_SCOPES, 'folders:manage']);

    $this->getJson("/api/v1/folders/{$pasta->id}")->assertForbidden();
    $this->deleteJson("/api/v1/folders/{$pasta->id}")->assertForbidden();

    $this->assertDatabaseHas('folders', ['id' => $pasta->id]);
});

it('recusa ver e apagar a etiqueta de outro utilizador', function () {
    $etiqueta = makeTag(User::factory()->create());
    Passport::actingAs($this->user, TODOS_SCOPES);

    $this->getJson("/api/v1/tags/{$etiqueta->id}")->assertForbidden();
    $this->deleteJson("/api/v1/tags/{$etiqueta->id}")->assertForbidden();

    $this->assertDatabaseHas('tags', ['id' => $etiqueta->id]);
});