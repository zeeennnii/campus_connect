<section>
    <header>
        <h2 class="text-lg font-bold text-[#19263d]">
            {{ __('Profile Information') }}
        </h2>

        <p class="mt-1 text-sm leading-6 text-slate-600">
            {{ __("Update your account's profile information and email address.") }}
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="mt-6 space-y-6">
        @csrf
        @method('patch')

        <div class="rounded-2xl border border-[#c9defb] bg-white/80 p-5 sm:p-6">
            <div class="flex flex-col items-start gap-5 sm:flex-row sm:items-center">
                @if ($user->profile_photo_path)
                    <img src="{{ route('profile.photo', $user) }}" alt="Current profile photo" class="h-24 w-24 shrink-0 rounded-full object-cover ring-4 ring-[#dceaff]">
                @else
                    <span aria-hidden="true" class="grid h-24 w-24 shrink-0 place-items-center rounded-full bg-[#dceaff] text-3xl font-bold text-[#104db0] ring-4 ring-[#eff6ff]">{{ Str::upper(Str::substr($user->name, 0, 1)) }}</span>
                @endif
                <div class="min-w-0 flex-1">
                    <x-input-label for="photo" :value="__('Profile photo')" />
                    <p class="mt-1 text-sm leading-6 text-slate-600">This photo appears alongside your name in event participants.</p>
                    <input id="photo" name="photo" type="file" accept="image/jpeg,image/png,image/webp" class="mt-3 block w-full max-w-sm text-sm text-slate-600 file:mr-3 file:cursor-pointer file:rounded-lg file:border-0 file:bg-[#1769e0] file:px-4 file:py-2 file:font-semibold file:text-white hover:file:bg-[#104db0]">
                    <p class="mt-2 text-xs text-slate-500">JPG, PNG or WebP, up to 2 MB. Save changes to update.</p>
                    <x-input-error class="mt-2" :messages="$errors->get('photo')" />
                </div>
            </div>
        </div>

        <div>
            <x-input-label for="name" :value="__('Name')" />
            <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $user->name)" required autofocus autocomplete="name" />
            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :value="old('email', $user->email)" required autocomplete="username" />
            <x-input-error class="mt-2" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div>
                    <p class="text-sm mt-2 text-gray-800">
                        {{ __('Your email address is unverified.') }}

                        <button form="send-verification" class="underline text-sm leading-6 text-slate-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#1769e0]">
                            {{ __('Click here to re-send the verification email.') }}
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 font-medium text-sm text-green-600">
                            {{ __('A new verification link has been sent to your email address.') }}
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div class="flex items-center gap-4">
            <button type="submit" class="inline-flex min-h-11 items-center rounded-xl bg-[#1769e0] px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-[#104db0] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#1769e0]">{{ __('Save changes') }}</button>

            @if (session('status') === 'profile-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm leading-6 text-slate-600"
                >{{ __('Saved.') }}</p>
            @endif
        </div>
    </form>
</section>
