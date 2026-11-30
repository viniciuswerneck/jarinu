<x-guest-layout>
    <x-slot name="title">Confirme seu e-mail</x-slot>

    <div class="mb-6">
        <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-brand-50 text-brand-700 ring-1 ring-brand-100">
            <x-icon name="envelope" class="h-6 w-6" />
        </span>
        <h1 class="mt-4 text-2xl font-bold tracking-tight text-slate-900">Confirme seu e-mail</h1>
        <p class="mt-2 text-sm leading-6 text-slate-600">
            Enviamos um link para <strong class="font-semibold text-slate-900 [overflow-wrap:anywhere]">{{ auth()->user()->email }}</strong>.
            Clique nele para ativar sua conta e poder publicar anúncios, avaliar comércios e cuidar da sua empresa.
        </p>
        <p class="mt-2 text-sm leading-6 text-slate-600">Não chegou? Confira a caixa de spam ou promoções e, se precisar, peça outro link.</p>
    </div>

    @if (session('status') === 'verification-link-sent')
        <div class="mb-4 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm font-medium text-green-700">
            Link enviado para {{ auth()->user()->email }}.
        </div>
    @elseif (session('status') === 'verification-send-failed')
        <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-700">
            Não conseguimos enviar o e-mail agora. Sua conta foi criada; tente "Reenviar e-mail" em alguns minutos.
        </div>
    @endif

    <div class="mt-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf

            <x-primary-button>
                Reenviar e-mail
            </x-primary-button>
        </form>

        <div class="flex items-center gap-4 text-sm">
            <a href="{{ route('profile.edit') }}" class="font-semibold text-slate-600 hover:text-slate-900">Corrigir e-mail</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf

                <button type="submit" class="rounded-md font-semibold text-slate-600 hover:text-slate-900 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-700">
                    Sair
                </button>
            </form>
        </div>
    </div>
</x-guest-layout>
