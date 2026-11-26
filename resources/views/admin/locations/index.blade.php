<x-app-layout>
    <div class="mx-auto max-w-7xl space-y-6 px-5 py-8 sm:px-8 sm:py-10">
        @include('admin.page-header', ['title' => 'Campus locations', 'description' => 'Add and manage locations for campus events.'])
        @include('admin.messages')
        <x-modal name="add-location" :show="$errors->any() && old('_form') === 'add-location'" maxWidth="lg" focusable>
            <div role="dialog" aria-modal="true" aria-labelledby="add-location-title" class="p-6 sm:p-8">
                <h2 id="add-location-title" class="text-xl font-bold text-[#19263d]">Add location</h2>
                <p class="mt-1 text-sm leading-6 text-slate-600">Create a new location for campus events.</p>
                <form method="POST" action="{{ route('admin.locations.store') }}" class="mt-6 space-y-5">
                    @csrf
                    <input type="hidden" name="_form" value="add-location">
                    <div>
                        <label for="new-location-name" class="block text-sm font-semibold text-slate-700">Location name <span aria-hidden="true" class="text-rose-600">*</span></label>
                        <input id="new-location-name" name="name" type="text" value="{{ old('name') }}" maxlength="150" required placeholder="Enter a location name" class="mt-2 w-full rounded-xl border-[#dce4f0] px-4 py-3 text-sm focus:border-[#1769e0] focus:ring-[#1769e0]">
                        <x-input-error class="mt-2" :messages="$errors->get('name')" />
                    </div>
                    <div>
                        <label for="new-location-description" class="block text-sm font-semibold text-slate-700">Description <span class="font-normal text-slate-500">(optional)</span></label>
                        <textarea id="new-location-description" name="description" rows="3" maxlength="1000" placeholder="Add a short description" class="mt-2 w-full rounded-xl border-[#dce4f0] px-4 py-3 text-sm focus:border-[#1769e0] focus:ring-[#1769e0]">{{ old('description') }}</textarea>
                        <x-input-error class="mt-2" :messages="$errors->get('description')" />
                    </div>
                    <div class="flex flex-wrap justify-end gap-3 border-t border-[#e4ebf5] pt-5">
                        <button type="button" x-on:click="$dispatch('close')" class="rounded-xl border border-[#dce4f0] px-5 py-3 text-sm font-semibold text-slate-700 hover:bg-[#f5f8ff]">Cancel</button>
                        <button type="submit" class="rounded-xl bg-[#1769e0] px-5 py-3 text-sm font-semibold text-white hover:bg-[#104db0]">Add location</button>
                    </div>
                </form>
            </div>
        </x-modal>
        <section class="overflow-hidden rounded-2xl border border-[#dce4f0] bg-white shadow-sm">
            <div class="border-b border-[#dce4f0] bg-[#f5f8ff] px-6 py-5">
                <div class="flex flex-wrap items-center justify-between gap-4">
                    <h2 class="text-lg font-bold text-[#19263d]">Locations</h2>
                    <button type="button" x-on:click="$dispatch('open-modal', 'add-location')" class="inline-flex min-h-10 items-center gap-2 rounded-xl bg-[#1769e0] px-4 py-2 text-sm font-semibold text-white hover:bg-[#104db0]"><span aria-hidden="true">+</span> Add location</button>
                </div>
                <div class="mt-4">
                    @include('admin.search', ['routeName' => 'admin.locations.index', 'inputId' => 'search-locations', 'label' => 'Search locations', 'placeholder' => 'Search by name'])
                </div>
            </div>
            @forelse ($locations as $location)
                <div class="flex flex-col justify-between gap-4 border-b border-[#e4ebf5] px-6 py-5 last:border-b-0 sm:flex-row sm:items-center">
                    <p class="break-words font-semibold text-[#19263d]">{{ $location->name }}</p>
                    <div class="flex flex-wrap gap-2">
                        <a href="{{ route('admin.locations.edit', $location) }}" class="rounded-lg bg-[#edf5ff] px-4 py-2 text-sm font-semibold text-[#104db0] hover:bg-blue-100">Edit</a>
                        <form method="POST" action="{{ route('admin.locations.destroy', $location) }}" onsubmit="return confirm('Delete this location?')">@csrf @method('DELETE')<button type="submit" class="rounded-lg bg-rose-50 px-4 py-2 text-sm font-semibold text-rose-700 hover:bg-rose-100">Delete</button></form>
                    </div>
                </div>
            @empty
                <p class="px-6 py-10 text-center text-sm text-slate-500">{{ $search !== '' ? 'No matching locations found.' : 'No locations added yet.' }}</p>
            @endforelse
        </section>
    </div>
</x-app-layout>