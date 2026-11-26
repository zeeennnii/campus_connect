<form method="GET" action="{{ route($routeName) }}" role="search" class="flex w-full max-w-3xl flex-wrap items-end gap-2">
    @isset($role)<input type="hidden" name="role" value="{{ $role }}">@endisset
    <div class="min-w-[12rem] flex-1">
        <label for="{{ $inputId }}" class="block text-xs font-semibold text-slate-600">{{ $label }}</label>
        <input id="{{ $inputId }}" type="search" name="search" value="{{ $search }}" maxlength="150" placeholder="{{ $placeholder }}" class="mt-1 w-full rounded-lg border-[#dce4f0] bg-white px-3 py-2 text-sm focus:border-[#1769e0] focus:ring-[#1769e0]">
    </div>
    <button type="submit" class="rounded-lg bg-[#1769e0] px-4 py-2 text-sm font-semibold text-white hover:bg-[#104db0]">Search</button>
    @if ($search !== '')
        <a href="{{ route($routeName, isset($role) ? ['role' => $role] : []) }}" class="rounded-lg border border-[#dce4f0] bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-[#edf5ff]">Clear</a>
    @endif
</form>