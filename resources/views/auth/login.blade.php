<x-guest-layout>
    <x-auth-session-status class="guest-status" :status="session('status')" />

    <div class="guest-form-heading">
        <span>Bienvenido</span>
        <h2>Inicia sesión</h2>
        <p>Ingresa tus datos para continuar.</p>
    </div>

    <form class="guest-form" method="POST" action="{{ route('login') }}">
        @csrf

        <div class="guest-field">
            <x-input-label for="email" value="Correo electrónico" />
            <x-text-input id="email" class="guest-input mt-1 block w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="guest-field">
            <x-input-label for="password" value="Contraseña" />
            <x-text-input id="password" class="guest-input mt-1 block w-full"
                          type="password"
                          name="password"
                          required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="guest-remember">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" name="remember">
                <span class="ms-2 text-sm text-gray-600">Recordarme</span>
            </label>
        </div>

        <div class="guest-actions">
            @if (Route::has('password.request'))
                <a class="guest-forgot" href="{{ route('password.request') }}">
                    ¿Olvidaste tu contraseña?
                </a>
            @endif

            <x-primary-button class="guest-submit">
                Entrar al sistema <span aria-hidden="true">→</span>
            </x-primary-button>
        </div>
    </form>

    <div class="guest-help">
        ¿Problemas para acceder? Consulta con el <strong>administrador</strong> de tu organización.
    </div>
</x-guest-layout>
