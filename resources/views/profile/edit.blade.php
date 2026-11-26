<x-app-layout>
    <div class="mx-auto max-w-5xl px-5 py-8 sm:px-8 sm:py-10">
        <section class="rounded-3xl bg-gradient-to-br from-[#1769e0] to-[#104db0] px-6 py-8 text-white sm:px-10">
            <p class="text-sm font-semibold text-blue-100">Account settings</p>
            <h1 class="mt-2 text-2xl font-bold tracking-tight sm:text-3xl">Profile settings</h1>
            <p class="mt-2 text-sm leading-6 text-blue-100">Manage your profile photo, account details, and password.</p>
        </section>

        <div class="mt-6 grid gap-6">
            <div class="rounded-2xl border border-[#cddff8] bg-[#eaf3ff] p-6 shadow-sm sm:p-8">
                <div class="max-w-2xl">@include('profile.partials.update-profile-information-form')</div>
            </div>
            <div class="rounded-2xl border border-[#cddff8] bg-[#eaf3ff] p-6 shadow-sm sm:p-8">
                <div class="max-w-2xl">@include('profile.partials.update-password-form')</div>
            </div>
            <div class="rounded-2xl border border-[#cddff8] bg-[#eaf3ff] p-6 shadow-sm sm:p-8">
                <div class="max-w-2xl">@include('profile.partials.delete-user-form')</div>
            </div>
        </div>
    </div>
</x-app-layout>