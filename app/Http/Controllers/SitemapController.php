<?php

namespace App\Http\Controllers;

use App\Models\Community;
use App\Models\Event;
use App\Models\Page;
use App\Models\Pastoral;
use App\Models\Post;
use Illuminate\Http\Response as HttpResponse;

class SitemapController extends Controller
{
    public function index(): HttpResponse
    {
        $entries = [
            ['loc' => route('home'), 'lastmod' => now()->toDateString()],
            ['loc' => route('agenda'), 'lastmod' => now()->toDateString()],
            ['loc' => route('pastorais'), 'lastmod' => now()->toDateString()],
            ['loc' => route('comunidades'), 'lastmod' => now()->toDateString()],
            ['loc' => route('noticias'), 'lastmod' => now()->toDateString()],
            ['loc' => route('galeria'), 'lastmod' => now()->toDateString()],
        ];

        foreach (Page::active()->get() as $page) {
            $entries[] = ['loc' => route('page.show', $page), 'lastmod' => $page->updated_at->toDateString()];
        }

        foreach (Pastoral::active()->get() as $pastoral) {
            $entries[] = ['loc' => route('pastorais.show', $pastoral), 'lastmod' => $pastoral->updated_at->toDateString()];
        }

        foreach (Community::active()->get() as $community) {
            $entries[] = ['loc' => route('comunidades.show', $community), 'lastmod' => $community->updated_at->toDateString()];
        }

        foreach (Post::published()->get() as $post) {
            $entries[] = ['loc' => route('noticias.show', $post), 'lastmod' => $post->updated_at->toDateString()];
        }

        foreach (Event::active()->upcoming()->get() as $event) {
            $entries[] = ['loc' => route('agenda.show', $event), 'lastmod' => $event->updated_at->toDateString()];
        }

        return response()
            ->view('sitemap', ['entries' => $entries])
            ->header('Content-Type', 'text/xml');
    }
}
