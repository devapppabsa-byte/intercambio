<?php

use App\Models\Assignment;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;

uses(LazilyRefreshDatabase::class);

it('redirige a los invitados que intentan sortear', function () {
    $this->post('/sorteo')->assertRedirect(route('login'));
});

it('rechaza el sorteo con menos de dos participantes', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->post('/sorteo')
        ->assertSessionHasErrors('sorteo');

    expect(Assignment::query()->count())->toBe(0);
});

it('asigna un destinatario distinto a cada participante', function () {
    $participants = User::factory()->count(4)->create();

    $this->actingAs($participants->first())
        ->post('/sorteo')
        ->assertRedirect(route('dashboard'));

    $assignments = Assignment::query()->get(['giver_id', 'receiver_id']);

    expect($assignments)->toHaveCount(4)
        ->and($assignments->pluck('giver_id')->unique())->toHaveCount(4)
        ->and($assignments->pluck('receiver_id')->unique())->toHaveCount(4)
        ->and($assignments->contains(fn (Assignment $assignment) => $assignment->giver_id === $assignment->receiver_id))->toBeFalse();
});

it('muestra el destinatario asignado en el panel', function () {
    $participants = User::factory()->count(2)->create();

    $this->actingAs($participants->first())->post('/sorteo');

    $assignment = Assignment::query()
        ->where('giver_id', $participants->first()->id)
        ->firstOrFail();

    $assignment->receiver->update([
        'gift_ideas' => 'Una taza artesanal',
        'gift_size' => 'M',
        'gift_style' => 'Verde y madera',
        'gift_notes' => 'Sin azúcar, por favor.',
    ]);

    $this->get('/panel')
        ->assertOk()
        ->assertSee($assignment->receiver->name)
        ->assertSee('Una taza artesanal')
        ->assertSee('M')
        ->assertSee('Verde y madera')
        ->assertSee('Sin azúcar, por favor.');
});

it('muestra un aviso cuando el destinatario no dejó preferencias', function () {
    $participants = User::factory()->count(2)->create();

    $this->actingAs($participants->first())->post('/sorteo');

    $assignment = Assignment::query()
        ->where('giver_id', $participants->first()->id)
        ->firstOrFail();

    $assignment->receiver->update([
        'gift_ideas' => null,
        'gift_size' => null,
        'gift_style' => null,
        'gift_notes' => null,
    ]);

    $this->get('/panel')
        ->assertOk()
        ->assertSee('No ha dejado pistas. Aquí toca improvisar.');
});

it('impide repetir el sorteo', function () {
    $participants = User::factory()->count(2)->create();

    $this->actingAs($participants->first())->post('/sorteo');

    $this->actingAs($participants->first())
        ->post('/sorteo')
        ->assertSessionHasErrors('sorteo');

    expect(Assignment::query()->count())->toBe(2);
});
