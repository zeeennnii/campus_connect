<x-app-layout>
    <div class="mx-auto max-w-7xl space-y-6 px-5 py-8 sm:px-8 sm:py-10">
        <section class="rounded-3xl bg-gradient-to-br from-[#1769e0] to-[#104db0] px-6 py-8 text-white sm:px-10">
            <a href="{{ route('admin.events.index') }}" class="inline-flex rounded-xl bg-white px-4 py-2 text-sm font-semibold text-[#104db0] hover:bg-blue-50 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white">Back</a>
            <p class="mt-6 text-sm font-semibold text-blue-100">Event details</p>
            <h1 class="mt-2 break-words text-2xl font-bold tracking-tight sm:text-3xl">{{ $event->title }}</h1>
            <p class="mt-2 break-words text-sm text-blue-100">Organized by {{ $event->organizer->name ?? 'Not available' }}</p>
        </section>
        <div class="grid items-start gap-5 lg:grid-cols-3">
            <div class="space-y-5 lg:col-span-2">
                <section class="rounded-2xl border border-[#dce4f0] bg-white p-6 shadow-sm">
                    <h2 class="text-lg font-bold text-[#19263d]">About this event</h2>
                    <p class="mt-3 whitespace-pre-line break-words text-sm leading-7 text-slate-600">{{ $event->description ?: 'No description has been provided.' }}</p>
                </section>
                <section class="rounded-2xl border border-[#dce4f0] bg-white p-6 shadow-sm">
                    <h2 class="text-lg font-bold text-[#19263d]">Event information</h2>
                    <dl class="mt-5 grid gap-5 sm:grid-cols-2">
                        <div><dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Date</dt><dd class="mt-1 text-sm font-semibold text-[#19263d]">{{ $event->event_date->format('M j, Y') }}</dd></div>
                        <div><dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Time</dt><dd class="mt-1 text-sm font-semibold text-[#19263d]">{{ substr($event->start_time, 0, 5) }} – {{ substr($event->end_time, 0, 5) }}</dd></div>
                        <div><dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Location</dt><dd class="mt-1 break-words text-sm font-semibold text-[#19263d]">{{ $event->location->name ?? 'Location not set' }}</dd></div>
                        <div><dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Category</dt><dd class="mt-1 break-words text-sm font-semibold text-[#19263d]">{{ $event->category->name ?? 'Uncategorized' }}</dd></div>
                    </dl>
                </section>
            </div>
            <section class="rounded-2xl border border-[#c9defb] bg-[#eaf3ff] p-6 shadow-sm">
                <h2 class="text-lg font-bold text-[#19263d]">Participation</h2>
                <p class="mt-4 text-sm font-semibold capitalize text-[#104db0]">{{ $event->status }}</p>
                <p class="mt-2 text-3xl font-bold tabular-nums text-[#173d75]">{{ $event->participants->count() }}<span class="text-base font-medium text-slate-600"> / {{ $event->capacity }}</span></p>
                <p class="mt-1 text-xs text-slate-600">Current registrations</p>
                <h3 class="mt-6 border-t border-[#c9defb] pt-5 text-sm font-bold text-[#19263d]">Participants</h3>
                <ul class="mt-3 space-y-3">
                    @forelse ($event->participants as $participant)
                        <li class="flex items-center gap-3">
                            @if ($participant->profile_photo_path)<img src="{{ route('profile.photo', $participant) }}" alt="" class="h-9 w-9 shrink-0 rounded-full object-cover">
                            @else<span aria-hidden="true" class="grid h-9 w-9 shrink-0 place-items-center rounded-full bg-white text-sm font-bold text-[#104db0]">{{ Str::upper(Str::substr($participant->name, 0, 1)) }}</span>@endif
                            <span class="break-words text-sm text-slate-700">{{ $participant->name }}</span>
                        </li>
                    @empty
                        <li class="text-sm text-slate-600">No participants yet.</li>
                    @endforelse
                </ul>
            </section>
        </div>
    </div>
</x-app-layout>