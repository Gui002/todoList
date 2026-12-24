<?php

use App\Models\User;
use Laravel\Passport\Passport;
use Modules\Notes\Models\Note;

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