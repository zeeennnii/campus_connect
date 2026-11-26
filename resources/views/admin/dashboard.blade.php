<x-app-layout>
    <div class="mx-auto max-w-7xl space-y-8 px-5 py-8 sm:px-8 sm:py-10">
        @include('admin.page-header', ['title' => Auth::user()->name, 'nameFirst' => true, 'description' => 'Monitor campus activity and participation at a glance.'])

        <section aria-label="Dashboard statistics" class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            @foreach ([
                ['Total users', $stats['users'], 'Registered accounts', 'bg-[#e4efff] border-[#c9defb]', 'text-blue-700', 'M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2 M10 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8'],
                ['Total events', $stats['events'], 'All event statuses', 'bg-[#e1f4ef] border-[#c3e6dc]', 'text-teal-700', 'M4 6h16v15H4z M8 3v6 M16 3v6 M4 10h16'],
                ['Upcoming open', $stats['upcoming'], 'From today onward', 'bg-[#efeaff] border-[#dbd0fa]', 'text-violet-700', 'M4 6h16v15H4z M8 3v6 M16 3v6 M4 10h16 M12 13v3l2 1'],
                ['Event registrations', $stats['registrations'], 'Current joins across all events', 'bg-[#fff1df] border-[#f2ddbd]', 'text-amber-700', 'M5 12l4 4L19 6'],
            ] as [$label, $value, $caption, $cardClass, $iconClass, $icon])
                <article tabindex="0" class="group relative rounded-2xl border p-5 shadow-sm focus-visible:outline focus-visible:outline-2 focus-visible:outline-[#1769e0] motion-safe:transition motion-safe:duration-200 motion-safe:hover:-translate-y-1 motion-safe:hover:shadow-md {{ $cardClass }}">
                    <div class="flex items-center justify-between gap-3">
                        <h2 class="text-sm font-semibold text-[#314764]">{{ $label }}</h2>
                        <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-white/80 {{ $iconClass }}">
                            <svg aria-hidden="true" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $icon }}"/></svg>
                        </span>
                    </div>
                    <p class="mt-3 text-3xl font-bold tabular-nums text-[#173d75]">{{ $value }}</p>
                    <p class="mt-2 text-xs leading-5 text-slate-600">{{ $caption }}</p>
                    <div role="tooltip" class="pointer-events-none absolute right-4 top-4 z-20 hidden w-40 rounded-xl bg-[#203345] px-3 py-2.5 text-white shadow-lg group-hover:block group-focus:block">
                        <p class="text-xs font-bold">{{ $label }}</p>
                        <p class="mt-1 text-xs text-slate-200">{{ $value }} · {{ $caption }}</p>
                    </div>
                </article>
            @endforeach
        </section>



        <div class="grid items-start gap-5 lg:grid-cols-2">
            <section aria-labelledby="top-categories" class="min-w-0 rounded-2xl border border-[#dce4f0] bg-white p-6 shadow-sm motion-safe:transition motion-safe:duration-200 motion-safe:hover:-translate-y-1 motion-safe:hover:shadow-md">
                <h2 id="top-categories" class="text-lg font-bold text-[#19263d]">Top categories</h2>
                <p class="mt-1 text-sm leading-6 text-slate-600">Up to 5 by number of events, including past and cancelled events.</p>
                @php($maxCategoryEvents = $topCategories->max('events_count') ?: 1)
                @if ($topCategories->isNotEmpty())
                    <div class="mt-6 overflow-x-auto pb-1">
                        <div class="grid min-w-[360px] grid-cols-5 gap-2 border-b border-slate-200 px-1">
                            @foreach ($topCategories as $item)
                                @php($colors = ['bg-[#1769e0]', 'bg-[#3b9fca]', 'bg-[#0d9488]', 'bg-[#e2a444]', 'bg-[#8476c8]'])
                                <div tabindex="0" role="img" aria-label="{{ $item->name }}, {{ $item->events_count }} {{ Str::plural('event', $item->events_count) }}, {{ round($item->events_count / $topCategories->sum('events_count') * 100) }}% of displayed top categories" class="group relative flex min-w-0 flex-col items-center justify-end rounded-md focus-visible:outline focus-visible:outline-2 focus-visible:outline-[#1769e0]">
                                    <span class="mb-2 text-xs font-bold tabular-nums text-slate-700">{{ $item->events_count }}</span>
                                    <div aria-hidden="true" class="flex h-36 w-full items-end justify-center">
                                        <div class="w-full max-w-12 rounded-t-md {{ $colors[$loop->index] }}" style="height: {{ $item->events_count / $maxCategoryEvents * 100 }}%"></div>
                                    </div>
                                    <div aria-hidden="true" @class(['pointer-events-none absolute bottom-8 z-20 hidden w-36 rounded-xl bg-[#203345] px-3 py-2.5 text-left text-white shadow-lg group-hover:block group-focus:block', 'left-0' => $loop->first, 'right-0' => $loop->last, 'left-1/2 -translate-x-1/2' => ! $loop->first && ! $loop->last])>
                                        <p class="break-words text-xs font-bold">{{ $item->name }}</p>
                                        <p class="mt-1 text-xs text-slate-200">{{ $item->events_count }} {{ Str::plural('event', $item->events_count) }} · {{ round($item->events_count / $topCategories->sum('events_count') * 100) }}%</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <div class="grid min-w-[360px] grid-cols-5 gap-2 px-1 pt-3">
                            @foreach ($topCategories as $item)
                                <p class="min-w-0 break-words text-center text-xs leading-4 text-slate-600">{{ $item->name }}</p>
                            @endforeach
                        </div>
                    </div>
                    <p class="mt-4 text-xs text-slate-500">Bar heights compare counts. Hover or focus for each share of the displayed categories.</p>
                @else
                    <p class="mt-6 text-sm text-slate-500">No events recorded yet.</p>
                @endif
            </section>

            <section aria-labelledby="top-locations" class="min-w-0 rounded-2xl border border-[#dce4f0] bg-white p-6 shadow-sm motion-safe:transition motion-safe:duration-200 motion-safe:hover:-translate-y-1 motion-safe:hover:shadow-md">
                <h2 id="top-locations" class="text-lg font-bold text-[#19263d]">Top locations</h2>
                <p class="mt-1 text-sm leading-6 text-slate-600">Up to 5 locations by number of events, including past and cancelled events.</p>
                @php($locationColors = ['#1769e0', '#3b9fca', '#0d9488', '#e2a444', '#8476c8'])
                @php($locationTotal = $topLocations->sum('events_count'))
                @php($locationStops = [])
                @php($locationPosition = 0)
                @foreach ($topLocations as $index => $item)
                    @php($locationNext = $locationPosition + ($item->events_count / $locationTotal * 100))
                    @php($locationStops[] = $locationColors[$index].' '.$locationPosition.'% '.$locationNext.'%')
                    @php($locationPosition = $locationNext)
                @endforeach
                @if ($locationTotal)
                    @php($locationStops[] = $locationColors[$topLocations->count() - 1].' 100% 100%')
                    <div x-data="{
                            active: null,
                            slices: {{ Illuminate\Support\Js::from($topLocations->map(fn ($item) => ['name' => $item->name, 'count' => $item->events_count, 'percent' => round($item->events_count / $locationTotal * 100), 'weight' => $item->events_count / $locationTotal])->values()) }},
                            locate(event) {
                                const bounds = this.$refs.pie.getBoundingClientRect();
                                const x = event.clientX - bounds.left - bounds.width / 2;
                                const y = event.clientY - bounds.top - bounds.height / 2;
                                let position = (Math.atan2(y, x) * 180 / Math.PI + 450) % 360 / 360;
                                this.active = this.slices.findIndex(slice => { position -= slice.weight; return position < 0; });
                                if (this.active < 0) this.active = this.slices.length - 1;
                            }
                        }" class="mt-6 flex flex-col items-center gap-6 sm:flex-row sm:justify-center">
                        <div class="relative shrink-0">
                            <div x-ref="pie" @mousemove="locate($event)" @mouseleave="active = null" aria-hidden="true" class="h-44 w-44 rounded-full" style="background: conic-gradient({{ implode(', ', $locationStops) }});"></div>
                            <div x-show="active !== null" style="display: none;" aria-hidden="true" class="pointer-events-none absolute left-1/2 top-1/4 z-20 w-36 -translate-x-1/2 rounded-xl bg-[#203345] px-3 py-2.5 text-white shadow-lg">
                                <p class="break-words text-xs font-bold" x-text="active !== null ? slices[active].name : ''"></p>
                                <p class="mt-1 text-xs text-slate-200" x-text="active !== null ? slices[active].count + (slices[active].count === 1 ? ' event · ' : ' events · ') + slices[active].percent + '%' : ''"></p>
                            </div>
                        </div>
                        <div class="w-full max-w-xs space-y-3">
                            @foreach ($topLocations as $index => $item)
                                <button type="button" @mouseenter="active = {{ $index }}" @mouseleave="active = null" @focus="active = {{ $index }}" @blur="active = null" class="flex w-full items-center justify-between gap-3 rounded-md text-left text-sm focus-visible:outline focus-visible:outline-2 focus-visible:outline-[#1769e0]" aria-label="{{ $item->name }}, {{ $item->events_count }} {{ Str::plural('event', $item->events_count) }}, {{ round($item->events_count / $locationTotal * 100) }}% of displayed locations">
                                    <span class="flex min-w-0 items-center gap-2 font-semibold text-slate-700"><span aria-hidden="true" class="h-3 w-3 shrink-0 rounded-sm" style="background: {{ $locationColors[$index] }}"></span><span class="break-words">{{ $item->name }}</span></span>
                                    <span class="shrink-0 tabular-nums text-slate-600">{{ $item->events_count }} <span class="text-xs text-slate-500">({{ round($item->events_count / $locationTotal * 100) }}%)</span></span>
                                </button>
                            @endforeach
                        </div>
                    </div>
                    <p class="mt-5 text-xs leading-5 text-slate-500">Hover over the pie or focus a location to see its share among the locations displayed.</p>
                @else
                    <p class="mt-6 text-sm text-slate-500">No events recorded yet.</p>
                @endif
            </section>
        </div>
        <div class="grid items-start gap-5 lg:grid-cols-2">
            <section aria-labelledby="users-title" class="rounded-2xl border border-[#dbd0fa] bg-[#f0edff] p-6 shadow-sm motion-safe:transition motion-safe:duration-200 motion-safe:hover:-translate-y-1 motion-safe:hover:shadow-md">
                <h2 id="users-title" class="text-lg font-bold text-[#34316d]">Registered accounts</h2>
                <p class="mt-1 text-sm text-slate-600">Current users by account type.</p>
                <dl class="mt-5 space-y-3">
                    @foreach (['student' => 'Students', 'admin' => 'Admins'] as $role => $label)
                        @php($roleCount = (int) ($roles[$role] ?? 0))
                        <div tabindex="0" class="group relative flex items-center justify-between gap-4 rounded-xl bg-white/75 px-4 py-3 focus-visible:outline focus-visible:outline-2 focus-visible:outline-[#1769e0]">
                            <dt class="text-sm font-semibold text-slate-700">{{ $label }}</dt>
                            <dd class="text-xl font-bold tabular-nums text-[#34316d]">{{ $roleCount }}</dd>
                            <div role="tooltip" class="pointer-events-none absolute right-3 top-1/2 z-20 hidden w-36 -translate-y-1/2 rounded-xl bg-[#203345] px-3 py-2.5 text-white shadow-lg group-hover:block group-focus:block">
                                <p class="text-xs font-bold">{{ $label }}</p>
                                <p class="mt-1 text-xs text-slate-200">{{ $roleCount }} {{ Str::plural('user', $roleCount) }} · {{ $stats['users'] ? round($roleCount / $stats['users'] * 100) : 0 }}%</p>
                            </div>
                        </div>
                    @endforeach
                </dl>
                <p class="mt-4 text-xs text-slate-600">{{ $categoriesCount }} {{ Str::plural('category', $categoriesCount) }} available for events.</p>
            </section>
        <section aria-labelledby="top-students" class="overflow-hidden rounded-2xl border border-[#dce4f0] bg-white shadow-sm motion-safe:transition motion-safe:duration-200 motion-safe:hover:-translate-y-1 motion-safe:hover:shadow-md">
            <div class="border-b border-[#dce4f0] bg-[#f5f8ff] px-6 py-5">
                <h2 id="top-students" class="text-lg font-bold text-[#19263d]">Top student organizers</h2>
                <p class="mt-1 text-sm leading-6 text-slate-600">Up to 10 students by events created, including past and cancelled events.</p>
            </div>
            <ol class="divide-y divide-[#e4ebf5]">
                @forelse ($topStudents as $student)
                    <li tabindex="0" class="group relative flex items-center gap-4 px-6 py-4 focus-visible:outline focus-visible:outline-2 focus-visible:outline-[#1769e0]">
                        <span class="grid h-8 w-8 shrink-0 place-items-center rounded-lg bg-[#edf5ff] text-sm font-bold tabular-nums text-[#104db0]">{{ $loop->iteration }}</span>
                        <span class="min-w-0 flex-1 break-words text-sm font-semibold text-[#19263d]">{{ $student->name }}</span>
                        <span class="shrink-0 rounded-full bg-[#f5f8ff] px-3 py-1.5 text-xs font-semibold tabular-nums text-[#104db0]">{{ $student->organized_events_count }} {{ Str::plural('event', $student->organized_events_count) }}</span>
                        <div role="tooltip" class="pointer-events-none absolute right-4 top-1/2 z-20 hidden w-44 -translate-y-1/2 rounded-xl bg-[#203345] px-3 py-2.5 text-white shadow-lg group-hover:block group-focus:block">
                            <p class="break-words text-xs font-bold">{{ $student->name }}</p>
                            <p class="mt-1 text-xs text-slate-200">{{ $student->organized_events_count }} {{ Str::plural('event', $student->organized_events_count) }} · {{ round($student->organized_events_count / $topStudents->sum('organized_events_count') * 100) }}% of listed</p>
                        </div>
                    </li>
                @empty
                    <li class="px-6 py-8 text-sm text-slate-500">No student-organized events yet.</li>
                @endforelse
            </ol>
            @if ($topStudents->isNotEmpty())<p class="border-t border-[#e4ebf5] px-6 py-3 text-xs text-slate-500">Ties are ordered by name.</p>@endif
        </section>
        </div>
    </div>
</x-app-layout>