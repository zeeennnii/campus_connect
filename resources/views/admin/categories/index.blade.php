<x-app-layout>
    <div class="mx-auto max-w-7xl space-y-6 px-5 py-8 sm:px-8 sm:py-10">
        @include('admin.page-header', ['title' => 'Manage categories', 'description' => 'Add and manage categories for campus events.'])
        @include('admin.messages')
        <x-modal name="add-category" :show="$errors->any() && old('_form') === 'add-category'" maxWidth="lg" focusable>
            <div role="dialog" aria-modal="true" aria-labelledby="add-category-title" class="p-6 sm:p-8">
                <h2 id="add-category-title" class="text-xl font-bold text-[#19263d]">Add category</h2>
                <p class="mt-1 text-sm leading-6 text-slate-600">Create a new category for campus events.</p>
                <form method="POST" action="{{ route('admin.categories.store') }}" class="mt-6 space-y-5">
                    @csrf
                    <input type="hidden" name="_form" value="add-category">
                    <div>
                        <label for="new-category-name" class="block text-sm font-semibold text-slate-700">Category name <span aria-hidden="true" class="text-rose-600">*</span></label>
                        <input id="new-category-name" name="name" type="text" value="{{ old('name') }}" maxlength="100" required placeholder="Enter a category name" class="mt-2 w-full rounded-xl border-[#dce4f0] px-4 py-3 text-sm focus:border-[#1769e0] focus:ring-[#1769e0]">
                        <x-input-error class="mt-2" :messages="$errors->get('name')" />
                    </div>
                    <div>
                        <label for="new-category-description" class="block text-sm font-semibold text-slate-700">Description <span class="font-normal text-slate-500">(optional)</span></label>
                        <textarea id="new-category-description" name="description" rows="3" maxlength="500" placeholder="Add a short description" class="mt-2 w-full rounded-xl border-[#dce4f0] px-4 py-3 text-sm focus:border-[#1769e0] focus:ring-[#1769e0]">{{ old('description') }}</textarea>
                        <x-input-error class="mt-2" :messages="$errors->get('description')" />
                    </div>
                    <div class="flex flex-wrap justify-end gap-3 border-t border-[#e4ebf5] pt-5">
                        <button type="button" x-on:click="$dispatch('close')" class="rounded-xl border border-[#dce4f0] px-5 py-3 text-sm font-semibold text-slate-700 hover:bg-[#f5f8ff]">Cancel</button>
                        <button type="submit" class="rounded-xl bg-[#1769e0] px-5 py-3 text-sm font-semibold text-white hover:bg-[#104db0]">Add category</button>
                    </div>
                </form>
            </div>
        </x-modal>
        <section class="overflow-hidden rounded-2xl border border-[#dce4f0] bg-white shadow-sm">
            <div class="border-b border-[#dce4f0] bg-[#f5f8ff] px-6 py-5">
                <div class="flex flex-wrap items-center justify-between gap-4">
                    <h2 class="text-lg font-bold text-[#19263d]">Categories</h2>
                    <button type="button" x-on:click="$dispatch('open-modal', 'add-category')" class="inline-flex min-h-10 items-center gap-2 rounded-xl bg-[#1769e0] px-4 py-2 text-sm font-semibold text-white hover:bg-[#104db0]"><span aria-hidden="true">+</span> Add category</button>
                </div>
                <div class="mt-4">
                    @include('admin.search', ['routeName' => 'admin.categories.index', 'inputId' => 'search-categories', 'label' => 'Search categories', 'placeholder' => 'Search by name'])
                </div>
            </div>
            @forelse ($categories as $category)
                <div class="flex flex-col justify-between gap-4 border-b border-[#e4ebf5] px-6 py-5 last:border-b-0 sm:flex-row sm:items-center">
                    <div class="min-w-0"><p class="break-words font-semibold text-[#19263d]">{{ $category->name }}</p>
                        @if ($category->description)<p class="mt-1 break-words text-sm text-slate-600">{{ $category->description }}</p>@endif
                        <p class="mt-2 text-xs text-slate-500">{{ $category->events_count }} {{ Str::plural('event', $category->events_count) }}</p>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        <a href="{{ route('admin.categories.edit', $category) }}" class="rounded-lg bg-[#edf5ff] px-4 py-2 text-sm font-semibold text-[#104db0] hover:bg-blue-100">Edit</a>
                        <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" onsubmit="return confirm('Delete this category?')">@csrf @method('DELETE')<button type="submit" class="rounded-lg bg-rose-50 px-4 py-2 text-sm font-semibold text-rose-700 hover:bg-rose-100">Delete</button></form>
                    </div>
                </div>
            @empty
                <p class="px-6 py-10 text-center text-sm text-slate-500">{{ $search !== '' ? 'No matching categories found.' : 'No categories added yet.' }}</p>
            @endforelse
        </section>
    </div>
</x-app-layout>