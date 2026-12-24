<?php

use App\Models\User;

beforeEach(function () {
    $this->artisan('passport:client', [
        '--personal' => true,
        '--name'     => 'Testes',
        '--provider' => 'users',
    ]);

    $this->payload = [
        'name'                  => 'Teste',
        'email'                 => 'teste@example.com',
        'password'              => 'password123',
        'password_confirmation' => 'password123',
    ];
});

it('regista um utilizador e devolve o token', function (){
    $response = $this->postJson('/api/v1/auth/register', $this->payload);

    $response->assertCreated()
    ->assertJsonStructure(['token_type', 'access_token', 'user']);

    $this->assertDatabaseHas('users', ['email' => 'teste@example.com']);
});

it('recusa registo com email repetido', function () {
    User::factory()->create(['email' => 'teste@example.com']);
    
    $this->postJson('/api/v1/auth/register', $this->payload)
    ->assertUnprocessable()
    ->assertJsonValidationErrors(['email']);
});

it('faz login com crendenciais correctas', function (){
    User::factory()->create([
        'email'     => 'teste@example.com',
        'password'  => 'password123',
    ]);

    $this->postJson('/api/v1/auth/login', [
         'email'      => 'teste@example.com',
         'password'  => 'password123',        
    ])->assertOk()->assertJsonStructure(['access_token']);
});

it('recusa login com password errada', function () {
    User::factory()->create(['email' => 'teste@example.com']);

    $this->postJson('/api/v1/auth/login', [
       'email'    => 'teste@example.com',
       'password' => 'errada', 
    ])->assertUnauthorized();
});

it('bloqueia /me sem token', function (){
    $this->getJson('/api/v1/auth/me')->assertUnauthorized();
});

it('devolve o utilizador em /me com token válido', function (){
    $token = $this->postJson('/api/v1/auth/register', $this->payload)
    ->json('access_token');

    $this->withToken($token)
    ->getJson('/api/v1/auth/me')
    ->assertOk()
    ->assertJsonFragment(['email' => 'teste@example.com']);    
});

it('invalida o token depois do logout', function (){
    $token =  $this->postJson('/api/v1/auth/register', $this->payload)
    ->json('access_token');

    $this->withToken($token)->postJson('api/v1/auth/logout')->assertOk();

    $this->app['auth']->forgetGuards();

    $this->withToken($token)->getJson('/api/v1/auth/me')->assertUnauthorized();
});



