<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\EventRequest;
use App\Models\Category;
use App\Models\Event;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class EventController extends Controller
{
    public function index(Request $request): View
    {
        $period = $request->query('periodo') === 'anteriores' ? 'anteriores' : 'proximos';

        $events = Event::query()
            ->with('category')
            ->when($period === 'proximos', fn ($query) => $query->upcoming()->orderBy('starts_at'))
            ->when($period === 'anteriores', fn ($query) => $query->past()->orderByDesc('starts_at'))
            ->paginate(20)
            ->withQueryString();

        return view('admin.events.index', [
            'events' => $events,
            'period' => $period,
        ]);
    }

    public function create(): View
    {
        return view('admin.events.create', [
            'event' => new Event(['is_published' => true]),
            'categories' => $this->categories(),
        ]);
    }

    public function store(EventRequest $request): RedirectResponse
    {
        $event = new Event($request->eventAttributes());
        $event->created_by = $request->user()->id;
        $event->slug = Event::uniqueSlug($event->title, Carbon::parse($request->validated('starts_at')));
        $event->save();

        $this->syncImage($request, $event);

        return redirect()
            ->route('admin.events.index')
            ->with('status', "Evento \"{$event->title}\" criado.");
    }

    public function edit(Event $event): View
    {
        return view('admin.events.edit', [
            'event' => $event,
            'categories' => $this->categories(),
        ]);
    }

    public function update(EventRequest $request, Event $event): RedirectResponse
    {
        $event->update($request->eventAttributes());

        $this->syncImage($request, $event);

        return redirect()
            ->route('admin.events.edit', $event)
            ->with('status', 'Evento atualizado.');
    }

    public function destroy(Event $event): RedirectResponse
    {
        $event->delete();

        return redirect()
            ->route('admin.events.index')
            ->with('status', 'Evento removido.');
    }

    /**
     * @return Collection<int, Category>
     */
    private function categories(): Collection
    {
        return Category::query()->where('type', 'event')->orderBy('name')->get();
    }

    private function syncImage(EventRequest $request, Event $event): void
    {
        $replacing = $request->hasFile('image');

        if (($replacing || $request->validated('remove_image')) && $event->image_path) {
            Storage::disk('public')->delete($event->image_path);
            $event->image_path = null;
        }

        if ($replacing) {
            $event->image_path = $request->file('image')->store("events/{$event->id}", 'public');
        }

        $event->save();
    }
}
