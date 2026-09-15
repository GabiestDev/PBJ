<?php

namespace App\Http\Controllers;

use App\Models\Pastoral;
use Inertia\Inertia;
use Inertia\Response;

class PastoralController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Pastoral/Index', [
            'pastorals' => Pastoral::active()->with('agents')->get(),
        ]);
    }

    public function show(Pastoral $pastoral): Response
    {
        abort_unless($pastoral->is_active, 404);

        return Inertia::render('Pastoral/Show', [
            'pastoral' => $pastoral->load(['agents' => fn($q) => $q->active()->ordered()]),
        ]);
    }
}