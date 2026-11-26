<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class EventModerationController extends Controller
{
    // All events, including cancelled ones
    public function index(Request $request)
    {
        $data = $request->validate(['search' => ['nullable', 'string', 'max:150']]);
        $search = trim($data['search'] ?? '');
        $escapedSearch = str_replace(['!', '%', '_'], ['!!', '!%', '!_'], mb_strtolower($search));

        return view('admin.events.index', [
            'search' => $search,
            'events' => Event::with(['organizer', 'category'])
                ->withCount('participants')
                ->when($search !== '', fn ($query) => $query->whereRaw("LOWER(title) LIKE ? ESCAPE '!'", ['%'.$escapedSearch.'%']))
                ->orderByDesc('event_date')
                ->orderByDesc('id')
                ->paginate(15)
                ->withQueryString(),
        ]);
    }

    public function show(Event $event)
    {
        $event->load(['organizer', 'category', 'location', 'participants']);

        return view('admin.events.show', ['event' => $event]);
    }

    public function cancel(Event $event)
    {
        $event->cancel();

        return back()->with('status', 'Event cancelled.');
    }

    public function destroy(Event $event)
    {
        Gate::authorize('delete', $event);
        $event->delete();

        return back()->with('status', 'Event removed.');
    }
}
