<x-app-layout>
    <div class="mx-auto max-w-6xl px-5 py-8 sm:px-8 sm:py-10">
        <section class="rounded-3xl bg-gradient-to-br from-[#1769e0] to-[#104db0] px-6 py-8 text-white sm:px-10">
            <p class="text-sm font-semibold text-blue-100">Your activities</p>
            <h1 class="mt-2 text-2xl font-bold tracking-tight sm:text-3xl">Joined events</h1>
            <p class="mt-2 text-sm leading-6 text-blue-100">Events you have joined, including past and cancelled events.</p>
        </section>
        <div class="mt-8 grid gap-4 md:grid-cols-2">
            @forelse ($events as $event)
                <a href="{{ route('events.show', ['event' => $event, 'from' => 'joined']) }}" class="rounded-2xl border border-[#e5e6e8] bg-[#fffefa] p-6 shadow-sm transition hover:border-[#1769e0] focus-visible:outline focus-visible:outline-2 focus-visible:outline-[#1769e0]">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <span class="rounded-full bg-[#e8f1ff] px-3 py-1 text-xs font-semibold text-[#104db0]">{{ $event->category->name ?? 'Uncategorized' }}</span>
                        <span class="text-xs font-semibold capitalize text-slate-600">{{ $event->status }}</span>
                    </div>
                    <h2 class="mt-4 break-words text-lg font-bold text-[#19263d]">{{ $event->title }}</h2>
                    <p class="mt-3 text-sm text-slate-600">{{ $event->event_date->format('M j, Y') }} · {{ substr($event->start_time, 0, 5) }}</p>
                    <p class="mt-1 text-sm text-slate-600">{{ $event->location->name ?? 'Location not set' }}</p>
                    <span class="mt-5 inline-block text-sm font-semibold text-[#1769e0]">View details</span>
                </a>
            @empty
                <p class="rounded-2xl border border-dashed border-[#cbd2dc] bg-[#fffefa] p-8 text-sm text-slate-600 md:col-span-2">You haven't joined any events yet.</p>
            @endforelse
        </div>
        <div class="mt-6">{{ $events->links() }}</div>
    </div>
</x-app-layout>