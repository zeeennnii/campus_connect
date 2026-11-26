<x-app-layout>
    <div class="mx-auto max-w-7xl space-y-6 px-5 py-8 sm:px-8 sm:py-10">
        @include('admin.page-header', ['title' => 'User details', 'description' => 'View this account’s information.'])
        <section class="rounded-2xl border border-[#dce4f0] bg-white p-6 shadow-sm sm:p-8">
            <div class="flex flex-wrap items-center gap-4">
                @if ($managedUser->profile_photo_path)
                    <img src="{{ route('profile.photo', $managedUser) }}" alt="" class="h-16 w-16 rounded-full object-cover">
                @else
                    <span aria-hidden="true" class="grid h-16 w-16 place-items-center rounded-full bg-[#edf5ff] text-xl font-bold text-[#104db0]">{{ Str::upper(Str::substr($managedUser->name, 0, 1)) }}</span>
                @endif
                <div class="min-w-0"><h2 class="break-words text-xl font-bold text-[#19263d]">{{ $managedUser->name }}</h2><p class="mt-1 text-sm capitalize text-slate-600">{{ $managedUser->role }}</p></div>
            </div>
            <dl class="mt-6 grid gap-5 border-t border-[#e4ebf5] pt-6 sm:grid-cols-2">
                <div><dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Email</dt><dd class="mt-1 break-all text-sm text-[#19263d]">{{ $managedUser->email }}</dd></div>
                <div><dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Joined</dt><dd class="mt-1 text-sm text-[#19263d]">{{ $managedUser->created_at?->format('M j, Y') ?? '—' }}</dd></div>
            </dl>
            <div class="mt-6 flex flex-wrap gap-3 border-t border-[#e4ebf5] pt-5">
                <a href="{{ route('admin.users.edit', $managedUser) }}" class="rounded-xl bg-[#1769e0] px-5 py-3 text-sm font-semibold text-white hover:bg-[#104db0]">Edit user</a>
                <a href="{{ route('admin.users.index', ['role' => $managedUser->role]) }}" class="rounded-xl border border-[#dce4f0] px-5 py-3 text-sm font-semibold text-slate-700 hover:bg-[#f5f8ff]">Back to users</a>
            </div>
        </section>
    </div>
</x-app-layout>