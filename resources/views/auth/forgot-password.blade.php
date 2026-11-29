<x-guest-layout>
    <div class="mb-6">
        <h1 class="text-2xl font-bold tracking-tight text-slate-900">Recuperar senha</h1>
        <p class="mt-2 text-sm text-slate-600">Informe seu e-mail e enviaremos um link para você definir uma nova senha.</p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
        @csrf

        <div>
            <x-input-label for="email" value="E-mail" />
            <x-text-input id="email" class="mt-1" type="email" name="email" :value="old('email')" required autofocus />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="space-y-4">
            <x-primary-button class="w-full">
                Enviar link de redefinição
            </x-primary-button>

            <p class="text-center text-sm text-slate-600">
                <a href="{{ route('login') }}" class="font-semibold text-brand-700 hover:text-brand-800 rounded-md focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-700">Voltar para entrar</a>
            </p>
        </div>
    </form>
</x-guest-layout>
