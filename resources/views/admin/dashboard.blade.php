<x-admin-layout>
    <x-slot name="title">Painel Administrativo · Portal de Jarinu</x-slot>

    <div class="space-y-8">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.2em] text-brand-700">Visão geral</p>
                <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-950">Painel Administrativo</h1>
                <p class="mt-2 max-w-2xl text-sm leading-6 text-slate-600">
                    Acompanhe o portal e gerencie as áreas da plataforma. Novos módulos serão habilitados conforme a evolução do projeto.
                </p>
            </div>
            <span class="inline-flex items-center rounded-full bg-brand-50 px-3 py-1 text-xs font-semibold uppercase tracking-wide text-brand-800 ring-1 ring-inset ring-brand-200">
                Controle total
            </span>
        </div>

        <section aria-labelledby="resumo-title">
            <div class="flex items-center justify-between">
                <h2 id="resumo-title" class="text-base font-semibold text-slate-900">Resumo do portal</h2>
                <p class="text-sm text-slate-500">Dados em tempo real</p>
            </div>
            <dl class="mt-4 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                @foreach ($stats as $stat)
                    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                        <dt class="text-sm font-medium text-slate-500">{{ $stat['label'] }}</dt>
                        <dd class="mt-2 flex items-baseline gap-2">
                            <span class="text-3xl font-bold tracking-tight text-slate-950">{{ $stat['value'] }}</span>
                        </dd>
                        <p class="mt-3 text-sm text-slate-500">{{ $stat['description'] }}</p>
                    </div>
                @endforeach
            </dl>
        </section>

        <section aria-labelledby="areas-title" class="rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-200 px-6 py-5">
                <h2 id="areas-title" class="text-base font-semibold text-slate-900">Áreas de gestão</h2>
                <p class="mt-1 text-sm text-slate-600">Acesso centralizado às áreas do Portal de Jarinu. Os módulos serão liberados nas próximas etapas.</p>
            </div>
            <div class="divide-y divide-slate-100">
                @foreach ([
                    ['name' => 'Guia', 'description' => 'Comércios, serviços, categorias e informações do guia da cidade.', 'status' => 'Disponível'],
                    ['name' => 'Empresas', 'description' => 'Perfis empresariais, reivindicações e responsáveis.', 'status' => 'Disponível'],
                    ['name' => 'Classificados', 'description' => 'Anúncios da comunidade, moderação e denúncias.', 'status' => 'Disponível'],
                    ['name' => 'Agenda', 'description' => 'Eventos, programação e calendário da cidade.', 'status' => 'Disponível'],
                    ['name' => 'História', 'description' => 'Conteúdo institucional e marcos históricos de Jarinu.', 'status' => 'Disponível'],
                    ['name' => 'Usuários', 'description' => 'Contas, permissões e acesso administrativo.', 'status' => 'Em breve'],
                    ['name' => 'Configurações', 'description' => 'Configurações gerais, categorias e preferências do portal.', 'status' => 'Em breve'],
                ] as $area)
                    <div class="flex flex-col gap-4 px-6 py-5 sm:flex-row sm:items-center sm:justify-between">
                        <div class="min-w-0">
                            <p class="text-sm font-semibold text-slate-900">{{ $area['name'] }}</p>
                            <p class="mt-1 text-sm text-slate-600">{{ $area['description'] }}</p>
                        </div>
                        <span class="inline-flex w-fit items-center rounded-full bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-600">
                            {{ $area['status'] }}
                        </span>
                    </div>
                @endforeach
            </div>
        </section>
    </div>
</x-admin-layout>
