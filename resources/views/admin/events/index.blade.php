<x-app-layout>
    <div class="mx-auto max-w-7xl space-y-6 px-5 py-8 sm:px-8 sm:py-10">
        @include('admin.page-header', ['title' => 'Manage events', 'description' => 'Review and manage campus events.'])
        @include('admin.messages')
        <section class="overflow-hidden rounded-2xl border border-[#dce4f0] bg-white shadow-sm">
            <div class="border-b border-[#dce4f0] bg-[#f5f8ff] px-6 py-5">
                <h2 class="text-lg font-bold text-[#19263d]">All events</h2>
                <p class="mt-1 text-sm text-slate-600">Review events, cancel open events, or remove events.</p>
                <div class="mt-4">
                    @include('admin.search', ['routeName' => 'admin.events.index', 'inputId' => 'search-events', 'label' => 'Search events', 'placeholder' => 'Search by event title'])
                </div>
            </div>
            @forelse ($events as $e)
                <div class="flex flex-col justify-between gap-4 border-b border-[#e4ebf5] px-6 py-5 last:border-b-0 lg:flex-row lg:items-center">
                    <div class="min-w-0">
                        <h3 class="break-words text-base font-semibold text-[#19263d]">{{ $e->title }}</h3>
                        <p class="mt-1 break-words text-sm text-slate-600">Organized by {{ $e->organizer->name }}</p>
                        <div class="mt-3 flex flex-wrap items-center gap-3 text-sm">
                            <span @class(['rounded-full px-3 py-1 text-xs font-semibold', 'bg-emerald-50 text-emerald-700' => $e->status === 'open', 'bg-slate-100 text-slate-700' => $e->status !== 'open'])>{{ ucfirst($e->status) }}</span>
                            <span class="text-slate-500">Participants {{ $e->participants_count }}/{{ $e->capacity }}</span>
                        </div>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        <a href="{{ route('admin.events.show', $e) }}" class="rounded-lg bg-[#edf5ff] px-4 py-2 text-sm font-semibold text-[#104db0] hover:bg-blue-100">View Details</a>
                        @if ($e->status === 'open')
                            <form method="POST" action="{{ route('admin.events.cancel', $e) }}" onsubmit="return confirm('Cancel this event?')">@csrf @method('PATCH')<button type="submit" class="rounded-lg bg-amber-50 px-4 py-2 text-sm font-semibold text-amber-800 hover:bg-amber-100">Cancel event</button></form>
                        @endif
                        <form method="POST" action="{{ route('admin.events.destroy', $e) }}" onsubmit="return confirm('Remove this event permanently?')">@csrf @method('DELETE')<button type="submit" class="rounded-lg bg-rose-50 px-4 py-2 text-sm font-semibold text-rose-700 hover:bg-rose-100">Remove event</button></form>
                    </div>
                </div>
            @empty
                <p class="px-6 py-10 text-center text-sm text-slate-500">{{ $search !== '' ? 'No matching events found.' : 'No events available.' }}</p>
            @endforelse
        </section>
        <div>{{ $events->links() }}</div>
    </div>
</x-app-layout>