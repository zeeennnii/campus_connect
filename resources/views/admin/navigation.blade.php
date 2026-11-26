<div
     :class="collapsed ? 'lg:w-20' : 'lg:w-64'"
     class="lg:shrink-0">
    <nav id="admin-menu" aria-label="Admin navigation" :class="{ 'hidden': !open }" class="hidden border-b border-[#dce4f0] bg-white px-3 py-5 lg:sticky lg:top-16 lg:flex lg:h-[calc(100vh-4rem)] lg:flex-col lg:border-b-0 lg:border-r lg:pt-0">
        <div class="hidden h-16 shrink-0 items-center gap-2 border-b border-[#e4ebf5] px-2 lg:flex" :class="collapsed ? 'justify-center' : 'justify-between'">
            <span :class="collapsed ? 'sr-only' : ''" class="text-xs font-bold uppercase tracking-wider text-slate-500">Admin menu</span>
            <button type="button" @click="collapsed = !collapsed" :aria-label="collapsed ? 'Expand sidebar' : 'Collapse sidebar'" :aria-expanded="!collapsed" :title="collapsed ? 'Expand sidebar' : 'Collapse sidebar'"
                    class="grid h-9 w-9 shrink-0 place-items-center rounded-lg border border-[#dce4f0] bg-[#f5f8ff] text-[#1769e0] transition hover:border-[#1769e0] hover:bg-[#edf5ff] focus-visible:outline focus-visible:outline-2 focus-visible:outline-[#1769e0]">
                <svg aria-hidden="true" class="h-5 w-5" :class="collapsed ? 'rotate-180' : ''" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M15 18l-6-6 6-6"/>
                </svg>
            </button>
        </div>
        <p class="mb-3 px-3 text-xs font-bold uppercase tracking-wider text-slate-500 lg:hidden">Admin menu</p>
        <div class="flex flex-col gap-1 lg:mt-3">
            @foreach ([
                ['admin.dashboard', 'admin.dashboard', 'Dashboard', 'M3 10.5 12 3l9 7.5V20a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1z'],
                ['admin.events.index', 'admin.events.*', 'Events', 'M4 6h16v15H4z M8 3v6 M16 3v6 M4 10h16'],
                ['admin.users.index', 'admin.users.*', 'Users', 'M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2 M10 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8 M17 11a4 4 0 0 0 0-8 M20 21v-2a4 4 0 0 0-3-3.87'],
                ['admin.categories.index', 'admin.categories.*', 'Categories', 'M4 5h7l9 9-7 7-9-9z M8 9h.01'],
                ['admin.locations.index', 'admin.locations.*', 'Locations', 'M20 10c0 5-8 11-8 11S4 15 4 10a8 8 0 1 1 16 0z M12 10h.01'],
                ['profile.edit', 'profile.*', 'Profile settings', 'M12 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8z M4 21a8 8 0 0 1 16 0'],
            ] as [$route, $pattern, $label, $icon])
                <a href="{{ route($route) }}" title="{{ $label }}" @if(request()->routeIs($pattern)) aria-current="page" @endif
                   @class(['flex min-h-12 items-center gap-3 rounded-xl px-3 text-sm font-semibold transition focus-visible:outline focus-visible:outline-2 focus-visible:outline-[#1769e0]', 'bg-[#edf5ff] text-[#104db0]' => request()->routeIs($pattern), 'text-slate-600 hover:bg-[#f5f8ff] hover:text-[#104db0]' => !request()->routeIs($pattern)])>
                    <svg aria-hidden="true" class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $icon }}"/></svg>
                    <span :class="collapsed ? 'lg:sr-only' : ''">{{ $label }}</span>
                </a>
            @endforeach
        </div>
        <div class="mt-8 border-t border-[#e4ebf5] pt-5 lg:mt-auto">

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" title="Log out" class="flex min-h-12 w-full items-center gap-3 rounded-xl px-3 text-left text-sm font-semibold text-slate-600 hover:bg-[#f5f8ff] focus-visible:outline focus-visible:outline-2 focus-visible:outline-[#1769e0]">
                    <svg aria-hidden="true" class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M10 17v3H4V4h6v3 M14 8l4 4-4 4 M8 12h10"/></svg>
                    <span :class="collapsed ? 'lg:sr-only' : ''">Log out</span>
                </button>
            </form>
        </div>
    </nav>
</div>