<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <h2 class="font-semibold text-xl text-slate-800 leading-tight">
                Minhas empresas
            </h2>
            <a href="{{ route('businesses.register.create') }}" class="inline-flex items-center justify-center rounded-md bg-brand-700 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-brand-800">
                Cadastrar empresa
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session('status'))
                <div class="flash-in rounded-md bg-green-50 p-4 text-sm text-green-700">
                    {{ session('status') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden border border-slate-200 shadow-sm sm:rounded-2xl">
                <div class="p-6 text-slate-900">
                    @if ($businesses->isEmpty())
                        <p class="text-sm text-slate-600">Você ainda não possui empresas vinculadas ao seu perfil.</p>
                        <a href="{{ route('businesses.register.create') }}" class="mt-4 inline-flex items-center justify-center rounded-md bg-brand-700 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-brand-800">
                            Cadastrar minha empresa
                        </a>
                    @else
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-slate-200">
                                <thead>
                                    <tr>
                                        <th scope="col" class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Empresa</th>
                                        <th scope="col" class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Categoria</th>
                                        <th scope="col" class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Status</th>
                                        <th scope="col" class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Perfil</th>
                                        <th scope="col" class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wide text-slate-500">Ações</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100 bg-white">
                                    @foreach ($businesses as $business)
                                        @php($completionPercent = $business->profileCompletionPercent())
                                        <tr>
                                            <td class="px-4 py-4 text-sm font-medium text-slate-900">{{ $business->name }}</td>
                                            <td class="px-4 py-4 text-sm text-slate-600">{{ $business->category?->name ?? 'Sem categoria' }}</td>
                                            <td class="px-4 py-4 text-sm text-slate-600">
                                                @if ($business->status === \App\Enums\BusinessStatus::PUBLISHED)
                                                    <span class="inline-flex items-center rounded-full bg-green-50 px-2.5 py-1 text-xs font-semibold text-green-700 ring-1 ring-inset ring-green-200">Publicada</span>
                                                @elseif ($business->status === \App\Enums\BusinessStatus::INACTIVE)
                                                    <span class="inline-flex items-center rounded-full bg-red-50 px-2.5 py-1 text-xs font-semibold text-red-700 ring-1 ring-inset ring-red-200">Inativa</span>
                                                @else
                                                    <span class="inline-flex items-center rounded-full bg-amber-50 px-2.5 py-1 text-xs font-semibold text-amber-700 ring-1 ring-inset ring-amber-200">Rascunho</span>
                                                @endif
                                            </td>
                                            <td class="px-4 py-4 text-sm text-slate-600">
                                                <div class="flex min-w-28 items-center gap-2">
                                                    <div class="h-2 flex-1 overflow-hidden rounded-full bg-slate-100">
                                                        <div @class(['h-full rounded-full', 'bg-green-500' => $completionPercent === 100, 'bg-amber-500' => $completionPercent < 100]) style="width: {{ $completionPercent }}%"></div>
                                                    </div>
                                                    <span @class(['text-xs font-semibold', 'text-green-700' => $completionPercent === 100, 'text-amber-700' => $completionPercent < 100])>{{ $completionPercent }}%</span>
                                                </div>
                                            </td>
                                            <td class="px-4 py-4 text-right text-sm">
                                                <div class="flex items-center justify-end gap-3">
                                                    <a href="{{ route('dashboard.businesses.posts.index', $business) }}" class="font-semibold text-brand-700 hover:text-brand-800">Postagens</a>
                                                    <a href="{{ route('dashboard.businesses.edit', $business) }}" class="font-semibold text-brand-700 hover:text-brand-800">Editar perfil</a>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
