<x-guest-layout>
    <!-- Session Status -->
    <img src="{{ asset('website/img/logo.png') }}" alt="HRPSP Logo" class="mb-4 mx-auto" style="width: 150px;">
    <div class=" mb-5">
        <h2 class="fw-bold " style="font-size:26px">Login using <span class="text-primary">email.</span></h2>
    </div>
    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />

            <div style="position:relative">
            <x-text-input id="password" class="block mt-1 w-full" style="padding-right:2.75rem"
                            type="password"
                            name="password"
                            required autocomplete="current-password" />
            <button type="button" data-password-toggle="password" aria-label="Show password" aria-pressed="false" style="position:absolute;right:10px;top:50%;transform:translateY(-50%);border:0;background:transparent;color:#64748b;cursor:pointer">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/><path class="password-toggle-slash" d="M3 3l18 18"/></svg>
            </button>
            </div>

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class=" mt-4 flex justify-between">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" name="remember">
                <span class="ml-2 text-sm text-gray-600">{{ __('Remember me') }}</span>
            </label>
            @if (Route::has('password.requestEmail'))
                <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="{{ route('password.requestEmail') }}">
                    {{ __('Forgot your password?') }}
                </a>
            @endif
        </div>

        <div class="flex items-center justify-end mt-4">
            <button class=" py-2 w-full text-white rounded-full text-center" style="background-color:#0A3AA9">
                {{ __('Log in') }}
            </button>
        </div>
       
    </form>
    @include('partials.password_toggle')
</x-guest-layout>
