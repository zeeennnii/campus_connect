<x-app-layout>
    <div class="mx-auto max-w-7xl space-y-6 px-5 py-8 sm:px-8 sm:py-10">
        @include('admin.page-header', ['title' => 'Edit user', 'description' => 'Update the account details below.'])
        @include('admin.messages')
        <section class="rounded-2xl border border-[#dce4f0] bg-white p-6 shadow-sm sm:p-8">
            <h2 class="text-lg font-bold text-[#19263d]">Account details</h2>
            <p class="mt-1 text-sm text-slate-600">{{ ucfirst($managedUser->role) }} account</p>
            <form method="POST" action="{{ route('admin.users.update', $managedUser) }}" class="mt-6 max-w-2xl space-y-5">
                @csrf @method('PATCH')
                <div><label for="name" class="block text-sm font-semibold text-slate-700">Name</label><input id="name" name="name" value="{{ old('name', $managedUser->name) }}" maxlength="255" required autocomplete="name" class="mt-2 w-full rounded-xl border-[#dce4f0] px-4 py-3 text-sm focus:border-[#1769e0] focus:ring-[#1769e0]"></div>
                <div><label for="email" class="block text-sm font-semibold text-slate-700">Email</label><input id="email" name="email" type="email" value="{{ old('email', $managedUser->email) }}" maxlength="255" required autocomplete="email" class="mt-2 w-full rounded-xl border-[#dce4f0] px-4 py-3 text-sm focus:border-[#1769e0] focus:ring-[#1769e0]"></div>
                <div class="flex flex-wrap gap-3 border-t border-[#e4ebf5] pt-5"><button type="submit" class="rounded-xl bg-[#1769e0] px-5 py-3 text-sm font-semibold text-white hover:bg-[#104db0]">Save changes</button><a href="{{ route('admin.users.index', ['role' => $managedUser->role]) }}" class="rounded-xl border border-[#dce4f0] px-5 py-3 text-sm font-semibold text-slate-700 hover:bg-[#f5f8ff]">Cancel</a></div>
            </form>
        </section>
    </div>
</x-app-layout>