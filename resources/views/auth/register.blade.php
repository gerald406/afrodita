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

        {{-- Alerta informativa sobre credenciales --}}
        <div class="mb-4 p-3 bg-blue-50 border-l-4 border-blue-500 text-blue-700 rounded-md text-sm">
            <i class="fas fa-info-circle mr-2"></i>
            <strong>Importante:</strong> Tu usuario es tu <strong>correo electrónico</strong> y tu contraseña es tu <strong>número de DNI</strong>.
        </div>

        <x-validation-errors class="mb-4" />

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div>
                <x-label for="name" value="Nombre y Apellidos" />
                <x-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
            </div>

            <div class="mt-4">
                <x-label for="dni" value="DNI / Identificación" />
                <x-input id="dni" class="block mt-1 w-full" type="text" name="dni" :value="old('dni')" required autocomplete="dni" placeholder="Ej: 12345678" />
            </div>

            <div class="mt-4">
                <x-label for="phone" value="Teléfono / Celular" />
                <x-input id="phone" class="block mt-1 w-full" type="text" name="phone" :value="old('phone')" required autocomplete="tel" placeholder="Ej: 999999999" />
            </div>

            <div class="mt-4">
                <x-label for="email" value="{{ __('Email') }}" />
                <x-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autocomplete="username" />
            </div>

            @if (Laravel\Jetstream\Jetstream::hasTermsAndPrivacyPolicyFeature())
                <div class="mt-4">
                    <x-label for="terms">
                        <div class="flex items-center">
                            <x-checkbox name="terms" id="terms" required />
                            <div class="ms-2">
                                {!! __('I agree to the :terms_of_service and :privacy_policy', [
                                        'terms_of_service' => '<a target="_blank" href="'.route('terms.show').'" class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">'.__('Terms of Service').'</a>',
                                        'privacy_policy' => '<a target="_blank" href="'.route('policy.show').'" class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">'.__('Privacy Policy').'</a>',
                                ]) !!}
                            </div>
                        </div>
                    </x-label>
                </div>
            @endif

            <div class="flex items-center justify-end mt-4">
                <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="{{ route('login') }}">
                    {{ __('Already registered?') }}
                </a>

                <x-button class="ms-4">
                    {{ __('Register') }}
                </x-button>
            </div>
        </form>
    </x-authentication-card>
</x-web-layout>