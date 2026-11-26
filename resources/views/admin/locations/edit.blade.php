<x-app-layout>
    <div class="mx-auto max-w-7xl space-y-6 px-5 py-8 sm:px-8 sm:py-10">
        @include('admin.page-header', ['title' => 'Edit location', 'description' => 'Update the location details below.'])
        @include('admin.messages')
        <section class="rounded-2xl border border-[#dce4f0] bg-white p-6 shadow-sm sm:p-8">
            <h2 class="text-lg font-bold text-[#19263d]">Location details</h2>
            <form method="POST" action="{{ route('admin.locations.update', $location) }}" class="mt-6 max-w-2xl space-y-5">
                @csrf @method('PUT')
                <div><label for="name" class="block text-sm font-semibold text-slate-700">Location name</label><input id="name" name="name" type="text" value="{{ old('name', $location->name) }}" maxlength="150" required class="mt-2 w-full rounded-xl border-[#dce4f0] px-4 py-3 text-sm focus:border-[#1769e0] focus:ring-[#1769e0]"></div>
                <div><label for="description" class="block text-sm font-semibold text-slate-700">Description</label><textarea id="description" name="description" rows="4" maxlength="1000" required class="mt-2 w-full rounded-xl border-[#dce4f0] px-4 py-3 text-sm focus:border-[#1769e0] focus:ring-[#1769e0]">{{ old('description', $location->description) }}</textarea></div>
                <div class="flex flex-wrap gap-3 border-t border-[#e4ebf5] pt-5"><button type="submit" class="rounded-xl bg-[#1769e0] px-5 py-3 text-sm font-semibold text-white hover:bg-[#104db0]">Save changes</button><a href="{{ route('admin.locations.index') }}" class="rounded-xl border border-[#dce4f0] px-5 py-3 text-sm font-semibold text-slate-700 hover:bg-[#f5f8ff]">Cancel</a></div>
            </form>
        </section>
    </div>
</x-app-layout>