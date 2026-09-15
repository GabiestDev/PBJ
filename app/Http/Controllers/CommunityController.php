<?php

namespace App\Http\Controllers;

use App\Models\Community;
use Inertia\Inertia;
use Inertia\Response;

class CommunityController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Community/Index', [
            'communities' => Community::active()->ordered()->get(),
        ]);
    }

    public function show(Community $community): Response
    {
        abort_unless($community->is_active, 404);

        return Inertia::render('Community/Show', [
            'community' => $community,
        ]);
    }
}
