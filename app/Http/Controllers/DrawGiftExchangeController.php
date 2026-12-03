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
                    'sorteo' => 'El sorteo ya se realizó y no puede repetirse.',
                ]);
            }

            if (count($participantIds) < 2) {
                throw ValidationException::withMessages([
                    'sorteo' => 'Se necesitan al menos dos participantes para sortear.',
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

        return redirect()->route('dashboard')->with('status', 'Sorteo realizado. Ya puedes ver a quién le regalarás.');
    }
}
