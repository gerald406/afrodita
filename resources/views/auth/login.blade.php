<x-web-layout>
    <x-authentication-card>
        <x-slot name="logo">
            {{-- Reemplazo del logo de Jetstream por el logo de la aplicación --}}
            @if(isset($web_settings) && $web_settings->site_logo)
                <img src="{{ asset($web_settings->site_logo) }}" alt="{{ $web_settings->site_name }}" class="h-12 w-auto object-contain">
            @else
                <div class="flex items-center gap-2">
                    <div class="w-10 h-10 bg-gradient-to-br from-red-500 to-orange-500 rounded-lg flex items-center justify-center text-white font-bold text-xl shadow-lg">
                        {{ substr($web_settings->site_name ?? 'A', 0, 1) }}
                    </div>
                    <span class="font-extrabold text-xl text-slate-800 tracking-tight">
                        {{ $web_settings->site_name ?? 'Afrodita' }}<span class="text-red-500">.</span>
                    </span>
                </div>
            @endif
        </x-slot>

        <x-validation-errors class="mb-4" />

        @session('status')
            <div class="mb-4 font-medium text-sm text-green-600">
                {{ $value }}
            </div>
        @endsession

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div>
                <x-label for="email" value="{{ __('Email') }}" />
                <x-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            </div>

            <div class="mt-4">
                <x-label for="password" value="{{ __('Password') }}" />
                <x-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="current-password" />
            </div>

            <div class="block mt-4">
                <label for="remember_me" class="flex items-center">
                    <x-checkbox id="remember_me" name="remember" />
                    <span class="ms-2 text-sm text-gray-600">{{ __('Remember me') }}</span>
                </label>
            </div>

            <div class="flex items-center justify-end mt-4">
                @if (Route::has('password.request'))
                    <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="{{ route('password.request') }}">
                        {{ __('Forgot your password?') }}
                    </a>
                @endif

                <x-button class="ms-4">
                    {{ __('Log in') }}
                </x-button>
            </div>
        </form>
    </x-authentication-card>
</x-web-layout>
