<?php

namespace App\Http\Controllers;

use App\Models\Photo;
use Inertia\Inertia;
use Inertia\Response;

class PhotoController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Gallery/Index', [
            'photos' => Photo::active()->ordered()->get(),
        ]);
    }
}
