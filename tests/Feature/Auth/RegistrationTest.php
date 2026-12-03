<?php

use App\Models\Assignment;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Hash;

uses(LazilyRefreshDatabase::class);

it('muestra el formulario de registro', function () {
    $this->get('/registro')
        ->assertOk()
        ->assertSee('Crea tu cuenta')
        ->assertSee('Preferencias de regalo')
        ->assertSee('¿Qué te gustaría recibir?');
});

it('registra a un participante y lo autentica', function () {
    $response = $this->post('/registro', [
        'name' => 'Ana Pérez',
        'email' => 'ANA@Example.com',
        'password' => 'secreto123',
        'password_confirmation' => 'secreto123',
        'gift_ideas' => 'Un libro de cocina',
        'gift_size' => 'M',
        'gift_style' => 'Verde y madera',
        'gift_notes' => 'Prefiero algo hecho a mano.',
    ]);

    $user = User::query()->where('email', 'ana@example.com')->firstOrFail();

    $response->assertRedirect(route('dashboard'));

    expect(Hash::check('secreto123', $user->password))->toBeTrue()
        ->and($user->gift_ideas)->toBe('Un libro de cocina')
        ->and($user->gift_size)->toBe('M')
        ->and($user->gift_style)->toBe('Verde y madera')
        ->and($user->gift_notes)->toBe('Prefiero algo hecho a mano.');

    $this->assertAuthenticatedAs($user);
});

it('exige las ideas de regalo para registrarse', function () {
    $this->post('/registro', [
        'name' => 'Ana Pérez',
        'email' => 'ana@example.com',
        'password' => 'secreto123',
        'password_confirmation' => 'secreto123',
    ])->assertSessionHasErrors('gift_ideas');

    expect(User::query()->count())->toBe(0);
});

it('permite omitir las preferencias opcionales', function () {
    $this->post('/registro', [
        'name' => 'Ana Pérez',
        'email' => 'ana@example.com',
        'password' => 'secreto123',
        'password_confirmation' => 'secreto123',
        'gift_ideas' => 'Algo navideño',
    ]);

    $user = User::query()->where('email', 'ana@example.com')->firstOrFail();

    expect($user->gift_size)->toBeNull()
        ->and($user->gift_style)->toBeNull()
        ->and($user->gift_notes)->toBeNull();
});

it('rechaza un correo ya registrado', function () {
    User::factory()->create(['email' => 'ana@example.com']);

    $this->post('/registro', [
        'name' => 'Otra Ana',
        'email' => 'ana@example.com',
        'password' => 'secreto123',
        'password_confirmation' => 'secreto123',
        'gift_ideas' => 'Una taza',
    ])->assertSessionHasErrors('email');

    expect(User::query()->count())->toBe(1);
});

it('rechaza contraseñas que no cumplen las reglas', function (array $passwordFields) {
    $this->post('/registro', array_merge([
        'name' => 'Ana Pérez',
        'email' => 'ana@example.com',
        'gift_ideas' => 'Una taza',
    ], $passwordFields))->assertSessionHasErrors('password');

    expect(User::query()->count())->toBe(0);
})->with([
    'demasiado corta' => [
        ['password' => 'corta', 'password_confirmation' => 'corta'],
    ],
    'confirmación distinta' => [
        ['password' => 'secreto123', 'password_confirmation' => 'otro12345'],
    ],
]);

it('bloquea el registro cuando el sorteo ya se realizó', function () {
    $participants = User::factory()->count(2)->create();

    Assignment::query()->create([
        'giver_id' => $participants[0]->id,
        'receiver_id' => $participants[1]->id,
    ]);

    $this->post('/registro', [
        'name' => 'Llegué tarde',
        'email' => 'tarde@example.com',
        'password' => 'secreto123',
        'password_confirmation' => 'secreto123',
        'gift_ideas' => 'Una taza',
    ])->assertSessionHasErrors('email');

    expect(User::query()->count())->toBe(2);
});
