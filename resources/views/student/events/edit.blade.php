<x-app-layout>
    <div class="mx-auto max-w-4xl px-5 py-8 sm:px-8 sm:py-10">
        <section class="rounded-3xl bg-gradient-to-br from-[#1769e0] to-[#104db0] px-6 py-8 text-white sm:px-10">
            <p class="text-sm font-semibold text-blue-100">Your activities</p>
            <h1 class="mt-2 text-3xl font-bold tracking-tight">Edit event</h1>
            <p class="mt-2 break-words text-sm text-blue-100">{{ $event->title }}</p>
        </section>
        <div class="mt-6 rounded-2xl border border-[#e4ebf5] bg-white p-6 shadow-sm sm:p-8">
            <h2 class="text-xl font-bold text-[#19263d]">Event details</h2>
            <p class="mt-1 text-sm text-slate-500">Update the details below. Fields marked with * are required.</p>

            {{-- Show all validation errors in one place --}}
            @if ($errors->any())
                <div class="mt-4 rounded-lg bg-red-50 p-4 text-sm text-red-700">
                    <ul class="list-disc pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('events.update', $event) }}" class="mt-7 space-y-6">
                @csrf
                @method('PUT')

                <div>
                    <label for="title" class="block text-sm font-semibold text-gray-700">Event title *</label>
                    <input id="title" name="title" type="text" required maxlength="150"
                           value="{{ old('title', $event->title) }}"
                           class="mt-2 w-full rounded-xl border-[#dce4f0] text-sm text-[#19263d] focus:border-[#1769e0] focus:ring-[#1769e0]">
                </div>

                <div>
                    <label for="description" class="block text-sm font-semibold text-gray-700">Description *</label>
                    <textarea id="description" name="description" rows="4" required maxlength="2000"
                              class="mt-2 w-full rounded-xl border-[#dce4f0] text-sm text-[#19263d] focus:border-[#1769e0] focus:ring-[#1769e0]">{{ old('description', $event->description) }}</textarea>
                </div>

                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="category_id" class="block text-sm font-semibold text-gray-700">Category *</label>
                        <select id="category_id" name="category_id" required class="mt-2 w-full rounded-xl border-[#dce4f0] text-sm text-[#19263d] focus:border-[#1769e0] focus:ring-[#1769e0]">
                            @foreach ($categories as $c)
                                <option value="{{ $c->id }}" @selected(old('category_id', $event->category_id) == $c->id)>{{ $c->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="location_id" class="block text-sm font-semibold text-gray-700">Location *</label>
                        <select id="location_id" name="location_id" required class="mt-2 w-full rounded-xl border-[#dce4f0] text-sm text-[#19263d] focus:border-[#1769e0] focus:ring-[#1769e0]">
                            @foreach ($locations as $l)
                                <option value="{{ $l->id }}" @selected(old('location_id', $event->location_id) == $l->id)>{{ $l->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid gap-5 sm:grid-cols-3">
                    <div>
                        <label for="event_date" class="block text-sm font-semibold text-gray-700">Date *</label>
                        <input id="event_date" name="event_date" type="date" required
                               value="{{ old('event_date', $event->event_date->format('Y-m-d')) }}"
                               class="mt-2 w-full rounded-xl border-[#dce4f0] text-sm text-[#19263d] focus:border-[#1769e0] focus:ring-[#1769e0]">
                    </div>
                    <div>
                        <label for="start_time" class="block text-sm font-semibold text-gray-700">Start time *</label>
                        <input id="start_time" name="start_time" type="time" required
                               value="{{ old('start_time', substr($event->start_time, 0, 5)) }}"
                               class="mt-2 w-full rounded-xl border-[#dce4f0] text-sm text-[#19263d] focus:border-[#1769e0] focus:ring-[#1769e0]">
                    </div>
                    <div>
                        <label for="end_time" class="block text-sm font-semibold text-gray-700">End time *</label>
                        <input id="end_time" name="end_time" type="time" required
                               value="{{ old('end_time', substr($event->end_time, 0, 5)) }}"
                               class="mt-2 w-full rounded-xl border-[#dce4f0] text-sm text-[#19263d] focus:border-[#1769e0] focus:ring-[#1769e0]">
                    </div>
                </div>

                <div>
                    <label for="capacity" class="block text-sm font-semibold text-gray-700">Participant limit *</label>
                    <input id="capacity" name="capacity" type="number" min="1" max="500" required
                           value="{{ old('capacity', $event->capacity) }}"
                           class="mt-2 w-full rounded-xl border-[#dce4f0] text-sm text-[#19263d] focus:border-[#1769e0] focus:ring-[#1769e0] sm:w-40">
                    <p class="mt-1 text-xs text-gray-500">Cannot be lower than the number of students who already joined.</p>
                </div>

                <div class="flex flex-wrap gap-3 border-t border-[#e4ebf5] pt-6">
                    <button type="submit" class="rounded-xl bg-[#1769e0] px-5 py-3 text-sm font-semibold text-white hover:bg-[#104db0]">Save changes</button>
                    <a href="{{ route('events.created') }}" class="rounded-xl border border-[#dce4f0] px-5 py-3 text-sm font-semibold text-slate-600 hover:bg-[#f5f8ff]">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>