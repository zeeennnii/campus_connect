<section class="rounded-3xl bg-gradient-to-br from-[#1769e0] to-[#104db0] px-6 py-8 text-white sm:px-10">
    @if ($nameFirst ?? false)
        <h1 class="break-words text-2xl font-bold tracking-tight sm:text-3xl">{{ $title }}</h1>
        <p class="mt-2 text-sm font-semibold text-blue-100">CampusConnect Administration</p>
    @else
        <p class="text-sm font-semibold text-blue-100">CampusConnect Administration</p>
        <h1 class="mt-2 break-words text-2xl font-bold tracking-tight sm:text-3xl">{{ $title }}</h1>
    @endif
    <p class="mt-2 text-sm leading-6 text-blue-100">{{ $description }}</p>
</section>