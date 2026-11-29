<x-guest-layout>
    <div class="mb-6">
        <h1 class="text-2xl font-bold tracking-tight text-slate-900">Acesse sua conta</h1>
        <p class="mt-2 text-sm text-slate-600">Entre para acompanhar sua conta no Portal de Jarinu.</p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <div>
            <x-input-label for="email" value="E-mail" />
            <x-text-input id="email" class="mt-1" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div>
            <div class="flex items-center justify-between gap-4">
                <x-input-label for="password" value="Senha" />
                @if (Route::has('password.request'))
                    <a class="text-sm font-medium text-brand-700 hover:text-brand-800 rounded-md focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-700" href="{{ route('password.request') }}">
                        Esqueceu a senha?
                    </a>
                @endif
            </div>

            <x-text-input id="password" class="mt-1"
                            type="password"
                            name="password"
                            required autocomplete="current-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="block">
            <label for="remember_me" class="inline-flex items-center gap-2">
                <input id="remember_me" type="checkbox" class="rounded border-slate-300 text-brand-700 shadow-sm focus:ring-brand-600" name="remember">
                <span class="text-sm text-slate-600">Lembrar de mim</span>
            </label>
        </div>

        <div class="space-y-4">
            <x-primary-button class="w-full">
                Entrar
            </x-primary-button>

            @if (Route::has('register'))
                <p class="text-center text-sm text-slate-600">
                    Ainda não tem conta?
                    <a href="{{ route('register') }}" class="font-semibold text-brand-700 hover:text-brand-800 rounded-md focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-700">Cadastre-se</a>
                </p>
            @endif
        </div>
    </form>
</x-guest-layout>
