<x-app-layout>
    <div class="mx-auto max-w-6xl px-5 py-8 sm:px-8 sm:py-10">
        <section aria-labelledby="dashboard-title" class="overflow-hidden rounded-3xl bg-gradient-to-br from-[#1769e0] to-[#104db0] px-6 py-9 text-white shadow-sm sm:px-10 sm:py-11">
            <h1 id="dashboard-title" class="break-words text-3xl font-bold tracking-tight sm:text-4xl">{{ Auth::user()->name }}</h1>
            <p class="mt-2 text-sm font-semibold text-[#e4eeff]">Student dashboard</p>
            <p class="mt-3 text-sm leading-6 text-[#e4eeff] sm:text-base">Here's an overview of your campus activities.</p>
        </section>

        <section aria-labelledby="overview-heading" class="mt-9">
            <div class="flex items-baseline justify-between gap-4">
                <h2 id="overview-heading" class="text-lg font-bold text-[#19263d]">Your activity</h2>
                <p class="text-xs font-medium text-slate-500">Your events</p>
            </div>
            <div class="mt-4 grid gap-4 sm:grid-cols-3">
                @foreach ([
                    ['Events created', $createdCount, 'All events you organized', 'bg-[#e4efff] border-[#c9defb]', 'bg-white/80 text-blue-700', 'M12 5v14 M5 12h14'],
                    ['Events joined', $joinedCount, 'All events you joined', 'bg-[#efeaff] border-[#dbd0fa]', 'bg-white/80 text-violet-700', 'M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2 M10 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8 M17 11l2 2 3-4'],
                    ['Upcoming joined', $upcomingCount, 'Open events from today onward', 'bg-[#e1f4ef] border-[#c3e6dc]', 'bg-white/80 text-teal-700', 'M4 6h16v15H4z M8 3v6 M16 3v6 M4 10h16 M12 13v3l2 1'],
                ] as [$label, $count, $description, $cardClass, $iconClass, $icon])
                    <div class="rounded-2xl border p-6 shadow-sm {{ $cardClass }}">
                        <div class="flex items-center justify-between gap-3">
                            <p class="text-sm font-semibold text-[#314764]">{{ $label }}</p>
                            <span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl {{ $iconClass }}">
                                <svg aria-hidden="true" class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $icon }}"/></svg>
                            </span>
                        </div>
                        <p class="mt-3 text-4xl font-bold tabular-nums text-[#173d75]">{{ $count }}</p>
                        <p class="mt-2 text-xs leading-5 text-slate-600">{{ $description }}</p>
                    </div>
                @endforeach
            </div>
        </section>

        <section aria-labelledby="created-status-title" class="mt-7 rounded-2xl border border-[#dce4f0] bg-white p-6 shadow-sm">
            <h2 id="created-status-title" class="text-lg font-bold text-[#19263d]">Your events by status</h2>
            <p class="mt-1 text-sm text-slate-600">Status of all events you created.</p>
            @php
                $statusTotal = (int) $eventStatuses->sum();
                $openCount = (int) ($eventStatuses['open'] ?? 0);
                $completedCount = (int) ($eventStatuses['completed'] ?? 0);
                $openEnd = $statusTotal ? $openCount / $statusTotal * 100 : 0;
                $completedEnd = $statusTotal ? ($openCount + $completedCount) / $statusTotal * 100 : 0;
            @endphp
            <div class="mt-6 flex flex-col items-center gap-7 sm:flex-row">
                <div aria-hidden="true" class="relative grid h-40 w-40 shrink-0 place-items-center rounded-full" style="background: {{ $statusTotal ? 'conic-gradient(#1769e0 0% '.$openEnd.'%, #0d9488 '.$openEnd.'% '.$completedEnd.'%, #e67570 '.$completedEnd.'% 100%)' : '#e9eef5' }};">
                    <div class="grid h-24 w-24 place-content-center rounded-full bg-white text-center">
                        <span class="text-3xl font-bold tabular-nums text-[#19263d]">{{ $statusTotal }}</span>
                        <span class="text-xs text-slate-500">your events</span>
                    </div>
                </div>
                <div class="w-full max-w-xs space-y-3">
                    @foreach (['open' => ['Open', 'bg-[#1769e0]'], 'completed' => ['Completed', 'bg-teal-600'], 'cancelled' => ['Cancelled', 'bg-[#e67570]']] as $status => [$label, $color])
                        @php($count = (int) ($eventStatuses[$status] ?? 0))
                        <div class="flex items-center justify-between gap-4 text-sm">
                            <span class="flex items-center gap-2 font-semibold text-slate-700"><span aria-hidden="true" class="h-3 w-3 shrink-0 rounded-sm {{ $color }}"></span>{{ $label }}</span>
                            <span class="shrink-0 tabular-nums text-slate-600">{{ $count }} <span class="text-xs text-slate-500">({{ $statusTotal ? round($count / $statusTotal * 100) : 0 }}%)</span></span>
                        </div>
                    @endforeach
                    @if (! $statusTotal)<p class="text-sm text-slate-500">No events created yet.</p>@endif
                </div>
            </div>
        </section>
        <section aria-labelledby="campus-heading" class="mt-10">
            <h2 id="campus-heading" class="text-lg font-bold text-[#19263d]">Around campus</h2>
            <p class="mt-1 text-sm leading-6 text-slate-600">A look at events and participation across all categories and locations.</p>
            <div class="mt-4 grid items-start gap-5 lg:grid-cols-5">
                <section aria-labelledby="categories-heading" class="overflow-hidden rounded-2xl border border-[#cddff8] bg-[#e8f2ff] shadow-sm lg:col-span-3">
                    <div class="flex flex-wrap items-start justify-between gap-4 border-b border-[#cddff8] px-6 py-5">
                        <div>
                            <h3 id="categories-heading" class="font-bold text-[#173d75]">Events by category</h3>
                            <p class="mt-1 text-xs leading-5 text-slate-600">Number of events, including past and cancelled events.</p>
                        </div>
                        <span class="rounded-full bg-white/80 px-3 py-1.5 text-xs font-bold text-[#104db0]">{{ $categories->sum('events_count') }} total</span>
                    </div>
                    @php($totalEvents = $categories->sum('events_count'))
                    <div class="flex flex-col gap-4 p-6">
                        @forelse ($categories as $category)
                            <div x-data="{ shown: false }" x-init="requestAnimationFrame(() => shown = true)">
                                <div class="flex items-center justify-between gap-3 text-sm">
                                    <span class="break-words font-semibold text-[#253d60]">{{ $category->name }}</span>
                                    <span class="shrink-0 font-bold tabular-nums text-[#104db0]">{{ $category->events_count }} <span class="font-normal text-slate-600">{{ Str::plural('event', $category->events_count) }}</span></span>
                                </div>
                                <div aria-hidden="true" class="mt-2 h-2 overflow-hidden rounded-full bg-[#cbdcf4]">
                                    <div class="h-full origin-left rounded-full bg-[#1769e0] transition-transform duration-1000 ease-out motion-reduce:transition-none" style="width: {{ $totalEvents ? $category->events_count / $totalEvents * 100 : 0 }}%" :class="shown ? 'scale-x-100' : 'scale-x-0'"></div>
                                </div>
                            </div>
                        @empty
                            <p class="text-sm text-slate-600">No categories available yet.</p>
                        @endforelse
                    </div>
                    @if ($totalEvents > 0)
                        <p class="px-6 pb-5 text-xs text-slate-600">Bar length shows the share of all events.</p>
                    @endif
                </section>

                <section aria-labelledby="participation-heading" class="rounded-2xl border border-[#d8d4f1] bg-[#f0edff] p-6 shadow-sm lg:col-span-2">
                    <h3 id="participation-heading" class="font-bold text-[#34316d]">Most popular for joining</h3>
                    <p class="mt-1 text-xs leading-5 text-slate-600">Based on current joins, including past and cancelled events.</p>
                    <div class="mt-5 flex flex-col gap-3">
                        @foreach ([
                            ['Category', $topCategories, 'bg-[#ddd8ff] text-[#5144a0]', 'M4 5h7l9 9-7 7-9-9z M8 9h.01'],
                            ['Location', $topLocations, 'bg-[#d7eafa] text-[#1769a8]', 'M20 10c0 5-8 11-8 11S4 15 4 10a8 8 0 1 1 16 0z M12 10h.01'],
                        ] as [$label, $items, $iconClass, $icon])
                            <article class="rounded-xl border border-white/80 bg-white/70 p-4">
                                <div class="flex items-center gap-3">
                                    <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl {{ $iconClass }}">
                                        <svg aria-hidden="true" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $icon }}"/></svg>
                                    </span>
                                    <div class="min-w-0">
                                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">{{ $label }}</p>
                                        @forelse ($items as $item)
                                            <p class="break-words text-base font-bold text-[#253d60]">{{ $item->name }}</p>
                                        @empty
                                            <p class="text-sm font-semibold text-slate-600">No joins yet</p>
                                        @endforelse
                                    </div>
                                </div>
                                @if ($items->isNotEmpty())
                                    <p class="mt-3 text-xs text-slate-600">{{ $items->first()->joins_count }} {{ Str::plural('join', $items->first()->joins_count) }} per leading {{ strtolower($label) }}@if ($items->count() > 1) · tied @endif</p>
                                @endif
                            </article>
                        @endforeach
                    </div>
                </section>
            </div>
        </section>
    </div>
</x-app-layout>