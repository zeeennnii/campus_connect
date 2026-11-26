<x-app-layout>
    <div class="mx-auto max-w-6xl px-5 py-8 sm:px-8 sm:py-10">
        <section class="flex flex-wrap items-end justify-between gap-5 rounded-3xl bg-gradient-to-br from-[#1769e0] to-[#104db0] px-6 py-8 text-white sm:px-10 sm:py-10">
            <div>
                <p class="text-sm font-semibold text-blue-100">Your activities</p>
                <h1 class="mt-2 text-3xl font-bold tracking-tight">Created events</h1>
                <p class="mt-2 text-sm text-blue-100">Manage the events you organize.</p>
            </div>
            <a href="{{ route('events.create') }}" class="inline-flex min-h-11 items-center gap-2 rounded-xl bg-white px-5 py-3 text-sm font-bold text-[#104db0] hover:bg-blue-50 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white"><span aria-hidden="true">+</span> Create event</a>
        </section>
        @if (session('status'))
            <p role="status" class="mt-6 rounded-xl bg-emerald-50 px-4 py-3 text-sm text-emerald-800">{{ session('status') }}</p>
        @endif
        <section aria-label="Created events" class="mt-7 overflow-hidden rounded-2xl border border-[#c9defb] bg-[#eaf3ff] shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full min-w-[800px] text-left text-sm">
                    <thead class="border-b border-[#bcd5f5] bg-[#d9e9ff] text-xs uppercase tracking-wide text-slate-600">
                        <tr>
                            <th scope="col" class="px-6 py-4">Event</th>
                            <th scope="col" class="px-4 py-4">Date and time</th>
                            <th scope="col" class="px-4 py-4">Location</th>
                            <th scope="col" class="px-4 py-4">Participants</th>
                            <th scope="col" class="px-4 py-4">Status</th>
                            <th scope="col" class="px-4 py-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#cddff8]">
                        @forelse ($events as $event)
                            <tr class="align-top even:bg-[#e1edff] hover:bg-[#d6e8ff]">
                                <td class="max-w-xs px-6 py-5">
                                    <a href="{{ route('events.show', ['event' => $event, 'from' => 'created']) }}" class="block break-words font-bold text-[#19263d] hover:text-[#1769e0]">{{ $event->title }}</a>
                                    <span class="mt-1 block text-xs text-slate-500">{{ $event->category->name ?? 'Uncategorized' }}</span>
                                </td>
                                <td class="whitespace-nowrap px-4 py-5 text-slate-600">{{ $event->event_date->format('M j, Y') }}<span class="mt-1 block text-xs">{{ substr($event->start_time, 0, 5) }}</span></td>
                                <td class="max-w-40 break-words px-4 py-5 text-slate-600">{{ $event->location->name ?? 'Location not set' }}</td>
                                <td class="px-4 py-5 tabular-nums text-slate-600">{{ $event->participants_count }} / {{ $event->capacity }}</td>
                                <td class="px-4 py-5"><span class="rounded-full bg-[#edf5ff] px-3 py-1 text-xs font-semibold capitalize text-[#104db0]">{{ $event->status }}</span></td>
                                <td class="px-4 py-5">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <a href="{{ route('events.show', ['event' => $event, 'from' => 'created']) }}" class="rounded-lg border border-[#dce4f0] px-3 py-2 font-semibold text-[#104db0] hover:bg-[#f5f8ff]">View</a>
                                        <a href="{{ route('events.edit', $event) }}" class="rounded-lg bg-[#edf5ff] px-3 py-2 font-semibold text-[#104db0] hover:bg-blue-100">Edit</a>
                                        @if ($event->participants_count === 0)
                                            <form method="POST" action="{{ route('events.destroy', $event) }}" onsubmit="return confirm('Delete this event?')">
                                                @csrf
                                                @method('DELETE')
                                                <input type="hidden" name="return_to" value="created">
                                                <button type="submit" class="rounded-lg bg-rose-50 px-3 py-2 font-semibold text-rose-700 hover:bg-rose-100">Delete</button>
                                            </form>
                                        @else
                                            <span class="text-xs leading-5 text-slate-500">Cannot delete with participants</span>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="px-6 py-10 text-center text-slate-500">You haven't created any events yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
        <div class="mt-6">{{ $events->links() }}</div>
    </div>
</x-app-layout>