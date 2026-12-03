<?php

use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;

uses(LazilyRefreshDatabase::class);

it('muestra el formulario de acceso', function () {
    $this->get('/login')
        ->assertOk()
        ->assertSee('Bienvenido de nuevo');
});

it('autentica a un participante con credenciales válidas', function () {
    $user = User::factory()->create(['email' => 'ana@example.com']);

    $this->post('/login', [
        'email' => 'ana@example.com',
        'password' => 'password',
    ])->assertRedirect(route('dashboard'));

    $this->assertAuthenticatedAs($user);
});

it('rechaza credenciales incorrectas', function () {
    User::factory()->create(['email' => 'ana@example.com']);

    $this->post('/login', [
        'email' => 'ana@example.com',
        'password' => 'contraseña-errónea',
    ])->assertSessionHasErrors('email');

    $this->assertGuest();
});

it('protege el panel de los invitados', function () {
    $this->get('/panel')->assertRedirect(route('login'));
});

it('cierra la sesión del participante', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->post('/logout')
        ->assertRedirect(route('home'));

    $this->assertGuest();
});

it('limita los intentos de acceso fallidos', function () {
    $credentials = ['email' => 'ana@example.com', 'password' => 'incorrecta'];

    for ($attempt = 0; $attempt < 5; $attempt++) {
        $this->post('/login', $credentials)->assertSessionHasErrors('email');
    }

    $this->post('/login', $credentials)->assertSessionHasErrors('email');

    expect(session('errors')->first('email'))->toContain('Demasiados intentos');
});
