<x-app-layout>
    <div class="mx-auto max-w-7xl space-y-6 px-5 py-8 sm:px-8 sm:py-10">
        @include('admin.page-header', ['title' => 'Manage users', 'description' => 'View and manage administrator and student accounts.'])
        @include('admin.messages')
        <section class="overflow-hidden rounded-2xl border border-[#dce4f0] bg-white shadow-sm">
            <div class="flex flex-wrap items-center justify-between gap-4 border-b border-[#dce4f0] bg-[#f5f8ff] px-6 py-5">
                <nav aria-label="User types" class="flex flex-wrap gap-2">
                    @foreach (['admin' => 'Admins', 'student' => 'Students'] as $value => $label)
                        <a href="{{ route('admin.users.index', ['role' => $value]) }}" @if ($role === $value) aria-current="page" @endif
                           @class(['rounded-lg px-4 py-2 text-sm font-semibold', 'bg-[#1769e0] text-white' => $role === $value, 'text-slate-600 hover:bg-white' => $role !== $value])>{{ $label }}</a>
                    @endforeach
                </nav>
                <a href="{{ route('admin.users.create', ['role' => $role]) }}" class="inline-flex min-h-10 items-center gap-2 rounded-xl bg-[#1769e0] px-4 py-2 text-sm font-semibold text-white hover:bg-[#104db0]"><span aria-hidden="true">+</span> Add {{ ucfirst($role) }}</a>
            </div>
            <div class="border-b border-[#e4ebf5] bg-[#f5f8ff] px-6 pb-5">
                @include('admin.search', ['routeName' => 'admin.users.index', 'inputId' => 'search-users', 'label' => 'Search users', 'placeholder' => 'Search by name or email', 'role' => $role])
            </div>
            <div class="overflow-x-auto">
                <table class="w-full min-w-[680px] text-left text-sm">
                    <thead class="border-b border-[#e4ebf5] text-xs uppercase tracking-wide text-slate-500"><tr><th scope="col" class="px-6 py-4">Name</th><th scope="col" class="px-4 py-4">Email</th><th scope="col" class="px-4 py-4">Joined</th><th scope="col" class="px-4 py-4">Actions</th></tr></thead>
                    <tbody class="divide-y divide-[#e4ebf5]">
                        @forelse ($users as $u)
                            <tr class="align-middle hover:bg-[#f8fbff]">
                                <td class="max-w-56 break-words px-6 py-5 font-semibold text-[#19263d]">{{ $u->name }} @if (Auth::id() === $u->id)<span class="text-xs font-medium text-slate-500">(You)</span>@endif</td>
                                <td class="max-w-64 break-all px-4 py-5 text-slate-600">{{ $u->email }}</td>
                                <td class="whitespace-nowrap px-4 py-5 text-slate-600">{{ $u->created_at?->format('M j, Y') ?? '—' }}</td>
                                <td class="px-4 py-5">
                                    <div class="flex flex-wrap gap-2">
                                        <a href="{{ route('admin.users.show', $u) }}" class="rounded-lg border border-[#dce4f0] px-3 py-2 font-semibold text-[#104db0] hover:bg-[#f5f8ff]">View</a>
                                        <a href="{{ route('admin.users.edit', $u) }}" class="rounded-lg bg-[#edf5ff] px-3 py-2 font-semibold text-[#104db0] hover:bg-blue-100">Edit</a>
                                        @if (Auth::id() !== $u->id)
                                            <form method="POST" action="{{ route('admin.users.destroy', $u) }}" onsubmit="return confirm('Delete this account? Their event registrations will also be removed.')">@csrf @method('DELETE')<button type="submit" class="rounded-lg bg-rose-50 px-3 py-2 font-semibold text-rose-700 hover:bg-rose-100">Delete</button></form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="px-6 py-10 text-center text-slate-500">{{ $search !== '' ? 'No matching users found.' : ($role === 'admin' ? 'No admins found.' : 'No students found.') }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
        <div>{{ $users->links() }}</div>
    </div>
</x-app-layout>