<x-admin-layout>
    <x-slot name="title">Contatos · Tem em Jarinu</x-slot>

    <div class="space-y-8">
        <div>
            <p class="text-sm font-semibold uppercase tracking-[0.2em] text-brand-700">Atendimento</p>
            <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-950">Contatos</h1>
            <p class="mt-2 max-w-2xl text-sm leading-6 text-slate-600">
                Mensagens do formulário de contato. Responda pelo seu e-mail e marque como respondida.
            </p>
        </div>

        @if (session('status'))
            <div class="rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">{{ session('status') }}</div>
        @endif
        @if (session('error'))
            <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">{{ session('error') }}</div>
        @endif

        <nav class="flex flex-wrap gap-2" aria-label="Filtrar por status">
            @foreach (\App\Enums\ContactMessageStatus::cases() as $case)
                <a href="{{ route('admin.contacts.index', ['status' => $case->value]) }}" @if ($case === $status) aria-current="page" @endif class="{{ $case === $status ? 'bg-brand-700 text-white' : 'bg-white text-slate-700 ring-1 ring-inset ring-slate-200 hover:bg-slate-50' }} inline-flex items-center gap-2 rounded-full px-4 py-2 text-sm font-semibold transition">
                    {{ $case->label() }}
                    <span class="{{ $case === $status ? 'bg-white/20' : 'bg-slate-100' }} rounded-full px-2 py-0.5 text-xs">{{ $counts[$case->value] ?? 0 }}</span>
                </a>
            @endforeach
        </nav>

        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <ul class="divide-y divide-slate-100">
                @forelse ($messages as $message)
                    <li id="contact-{{ $message->id }}" class="scroll-mt-24 flex flex-col gap-4 px-6 py-5 sm:flex-row sm:items-start sm:justify-between">
                        <div class="min-w-0 text-sm">
                            <div class="flex flex-wrap items-center gap-x-3 gap-y-1">
                                <span class="font-semibold text-slate-900">{{ $message->name }}</span>
                                <span class="rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-semibold text-slate-700">{{ $message->subject->label() }}</span>
                                <span class="text-xs text-slate-500">{{ $message->created_at->format('d/m/Y H:i') }}</span>
                            </div>
                            <p class="mt-1 text-slate-600 [overflow-wrap:anywhere]">{{ $message->email }}@if ($message->user) <span class="text-xs text-slate-400">(com conta)</span>@endif</p>
                            <p class="mt-3 whitespace-pre-line text-slate-700 [overflow-wrap:anywhere]">{{ $message->message }}</p>
                            @if ($message->answerer)
                                <p class="mt-2 text-xs text-slate-500">Respondida por {{ $message->answerer->name }} em {{ $message->answered_at->format('d/m/Y') }}</p>
                            @endif
                        </div>
                        <div class="flex shrink-0 gap-2">
                            <a href="mailto:{{ $message->email }}?subject={{ rawurlencode('Re: '.$message->subject->label().' — Tem em Jarinu') }}" class="rounded-md bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 ring-1 ring-inset ring-slate-200 hover:bg-slate-50">Responder</a>
                            @if ($message->status === \App\Enums\ContactMessageStatus::NEW)
                                <form method="POST" action="{{ route('admin.contacts.answer', $message) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="rounded-md bg-green-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-green-700">Marcar como respondida</button>
                                </form>
                            @endif
                            <form method="POST" action="{{ route('admin.contacts.destroy', $message) }}" onsubmit="return confirm('Apagar esta mensagem? Não dá para desfazer.')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="rounded-md bg-white px-3 py-1.5 text-xs font-semibold text-red-600 ring-1 ring-inset ring-red-200 hover:bg-red-50">Apagar</button>
                            </form>
                        </div>
                    </li>
                @empty
                    <li class="px-6 py-12 text-center text-sm text-slate-500">Nenhuma mensagem em "{{ $status->label() }}".</li>
                @endforelse
            </ul>

            @if ($messages->hasPages())
                <div class="border-t border-slate-200 px-6 py-4">{{ $messages->links() }}</div>
            @endif
        </section>
    </div>
</x-admin-layout>
