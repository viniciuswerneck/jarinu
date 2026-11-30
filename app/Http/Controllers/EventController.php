<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class EventController extends Controller
{
    public function index(Request $request): View
    {
        $past = $request->query('periodo') === 'anteriores';
        $categorySlug = trim((string) $request->query('categoria', ''));

        $events = Event::query()
            ->published()
            ->with('category')
            ->when($past, fn ($query) => $query->past()->orderByDesc('starts_at'), fn ($query) => $query->upcoming()->orderBy('starts_at'))
            ->when($categorySlug !== '', function ($query) use ($categorySlug) {
                $query->whereHas('category', fn ($query) => $query->where('type', 'event')->where('slug', $categorySlug));
            })
            ->paginate(18)
            ->withQueryString();

        return view('events.index', [
            'events' => $events,
            'months' => $events->getCollection()->groupBy(fn (Event $event) => $event->starts_at->format('Y-m')),
            'categories' => Category::query()->where('type', 'event')->where('is_active', true)->orderBy('name')->get(),
            'categorySlug' => $categorySlug,
            'past' => $past,
        ]);
    }

    public function show(Request $request, Event $event): View
    {
        abort_unless($event->is_published || $request->user()?->isAdmin(), 404);

        $event->load('category');

        return view('events.show', [
            'event' => $event,
            'related' => Event::query()
                ->published()
                ->with('category')
                ->upcoming()
                ->whereKeyNot($event->id)
                ->orderBy('starts_at')
                ->limit(3)
                ->get(),
        ]);
    }

    public function ics(Event $event): Response
    {
        abort_unless($event->is_published, 404);

        return response($event->toIcs(), 200, [
            'Content-Type' => 'text/calendar; charset=utf-8',
            'Content-Disposition' => 'attachment; filename="'.$event->slug.'.ics"',
        ]);
    }
}
