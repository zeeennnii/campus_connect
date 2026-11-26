@php($isStudent = Auth::user()?->role === 'student')

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>CampusConnect</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        @if ($isStudent)
            <div x-data="{ open: false, collapsed: false }" class="min-h-screen bg-[#f5f8ff]">
                <header class="sticky top-0 z-30 border-b border-[#dce4f0] bg-white">
                    <div class="flex h-16 items-center justify-between gap-4 px-5 sm:px-8">
                        <a href="{{ route('dashboard') }}" class="text-xl font-extrabold tracking-tight text-[#1769e0]">Campus<span class="text-[#182338]">Connect.</span></a>
                        <div class="flex min-w-0 items-center gap-3">
                            <a href="{{ route('profile.edit') }}" class="flex min-w-0 items-center gap-2 rounded-full p-1 focus-visible:outline focus-visible:outline-2 focus-visible:outline-[#1769e0]" aria-label="Profile settings for {{ Auth::user()->name }}">
                                @if (Auth::user()->profile_photo_path)
                                    <img src="{{ route('profile.photo', Auth::user()) }}" alt="" class="h-9 w-9 shrink-0 rounded-full object-cover ring-2 ring-[#dceaff]">
                                @else
                                    <span aria-hidden="true" class="grid h-9 w-9 shrink-0 place-items-center rounded-full bg-[#dceaff] text-sm font-bold text-[#104db0]">{{ Str::upper(Str::substr(Auth::user()->name, 0, 1)) }}</span>
                                @endif
                                <span class="hidden max-w-40 truncate text-sm font-semibold text-slate-700 sm:block sm:max-w-xs">{{ Auth::user()->name }}</span>
                            </a>
                            <button type="button" @click="open = !open" :aria-expanded="open" aria-controls="student-menu" class="rounded-lg border border-[#dce4f0] px-3 py-2 text-sm font-semibold text-[#104db0] lg:hidden">Menu</button>
                        </div>
                    </div>
                </header>
                <div class="lg:flex">
                    @include('student.navigation')
                    <div class="min-w-0 flex-1">
                        @isset($header)
                            <header class="bg-white shadow"><div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">{{ $header }}</div></header>
                        @endisset
                        <main>{{ $slot }}</main>
                    </div>
                </div>
            </div>
        @else
            <div x-data="{ open: false, collapsed: false }" class="min-h-screen bg-[#f5f8ff]">
                <header class="sticky top-0 z-30 border-b border-[#dce4f0] bg-white">
                    <div class="flex h-16 items-center justify-between gap-4 px-5 sm:px-8">
                        <a href="{{ route('admin.dashboard') }}" class="text-xl font-extrabold tracking-tight text-[#1769e0]">Campus<span class="text-[#182338]">Connect.</span></a>
                        <div class="flex min-w-0 items-center gap-3">
                            <a href="{{ route('profile.edit') }}" class="flex min-w-0 items-center gap-2 rounded-full p-1 focus-visible:outline focus-visible:outline-2 focus-visible:outline-[#1769e0]" aria-label="Profile settings for {{ Auth::user()->name }}">
                                @if (Auth::user()->profile_photo_path)
                                    <img src="{{ route('profile.photo', Auth::user()) }}" alt="" class="h-9 w-9 shrink-0 rounded-full object-cover ring-2 ring-[#dceaff]">
                                @else
                                    <span aria-hidden="true" class="grid h-9 w-9 shrink-0 place-items-center rounded-full bg-[#dceaff] text-sm font-bold text-[#104db0]">{{ Str::upper(Str::substr(Auth::user()->name, 0, 1)) }}</span>
                                @endif
                                <span class="hidden max-w-40 truncate text-sm font-semibold text-slate-700 sm:block sm:max-w-xs">{{ Auth::user()->name }}</span>
                            </a>
                            <button type="button" @click="open = !open" :aria-expanded="open" aria-controls="admin-menu" class="rounded-lg border border-[#dce4f0] px-3 py-2 text-sm font-semibold text-[#104db0] lg:hidden">Menu</button>
                        </div>
                    </div>
                </header>
                <div class="lg:flex">
                    @include('admin.navigation')
                    <div class="min-w-0 flex-1">
                        @isset($header)
                            <header class="bg-white shadow"><div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">{{ $header }}</div></header>
                        @endisset
                        <main>{{ $slot }}</main>
                    </div>
                </div>
            </div>
        @endif
    </body>
</html>