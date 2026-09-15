<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Inertia\Inertia;
use Inertia\Response;

class EventController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Event/Index', [
            'upcomingEvents' => Event::active()->upcoming()->paginate(10, ['*'], 'upcomingPage')->withQueryString(),
            'pastEvents' => Event::active()->past()->paginate(10, ['*'], 'pastPage')->withQueryString(),
        ]);
    }

    public function show(Event $event): Response
    {
        abort_unless($event->is_active, 404);

        return Inertia::render('Event/Show', [
            'event' => $event,
        ]);
    }
}