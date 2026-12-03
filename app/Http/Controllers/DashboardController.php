<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $assignment = $request->user()
            ->givenAssignment()
            ->with('receiver:id,name,gift_ideas,gift_size,gift_style,gift_notes')
            ->first();

        $drawWasHeld = Assignment::query()->exists();

        $participants = $drawWasHeld
            ? collect()
            : User::query()->orderBy('name')->get(['id', 'name']);

        return view('dashboard', [
            'assignment' => $assignment,
            'participants' => $participants,
            'drawWasHeld' => $drawWasHeld,
        ]);
    }
}
