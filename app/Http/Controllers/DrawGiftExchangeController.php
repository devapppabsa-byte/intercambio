<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class DrawGiftExchangeController extends Controller
{
    public function __invoke(): RedirectResponse
    {
        DB::transaction(function (): void {
            $participantIds = User::query()
                ->orderBy('id')
                ->lockForUpdate()
                ->pluck('id')
                ->all();

            if (Assignment::query()->exists()) {
                throw ValidationException::withMessages([
                    'sorteo' => 'El sorteo ya está hecho y no se puede repetir.',
                ]);
            }

            if (count($participantIds) < 2) {
                throw ValidationException::withMessages([
                    'sorteo' => 'Hacen falta al menos dos personas para hacer el sorteo.',
                ]);
            }

            $shuffledIds = collect($participantIds)->shuffle()->values()->all();
            $participantCount = count($shuffledIds);
            $assignments = [];

            foreach ($shuffledIds as $index => $giverId) {
                $assignments[] = [
                    'giver_id' => $giverId,
                    'receiver_id' => $shuffledIds[($index + 1) % $participantCount],
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }

            Assignment::insert($assignments);
        });

        return redirect()->route('dashboard')->with('status', '¡Sorteo hecho! Ya puedes ver a quién te toca regalar.');
    }
}
