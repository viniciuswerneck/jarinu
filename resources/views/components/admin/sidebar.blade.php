@php
    $pageParam = request()->route('page');
    $isTourismPage = request()->query('secao') === 'tourism'
        || ($pageParam instanceof \App\Models\Page && $pageParam->section === \App\Models\Page::SECTION_TOURISM);

    $navigation = [
        ['label' => 'Painel', 'route' => 'admin.dashboard', 'active' => request()->routeIs('admin.dashboard'), 'icon' => 'dashboard'],
        ['label' => 'Categorias', 'route' => 'admin.categories.index', 'active' => request()->routeIs('admin.categories.*'), 'icon' => 'guide'],
        ['label' => 'Empresas', 'route' => 'admin.businesses.index', 'active' => request()->routeIs('admin.businesses.*'), 'icon' => 'business'],
        ['label' => 'Reivindicações', 'route' => 'admin.claims.index', 'active' => request()->routeIs('admin.claims.*'), 'icon' => 'business'],
        ['label' => 'Avaliações', 'route' => 'admin.reviews.index', 'active' => request()->routeIs('admin.reviews.*'), 'icon' => 'star'],
        ['label' => 'Correções', 'route' => 'admin.corrections.index', 'active' => request()->routeIs('admin.corrections.*'), 'icon' => 'flag'],
        ['label' => 'Contatos', 'route' => 'admin.contacts.index', 'active' => request()->routeIs('admin.contacts.*'), 'icon' => 'envelope'],
        ['label' => 'Classificados', 'route' => 'admin.classifieds.index', 'active' => request()->routeIs('admin.classifieds.*'), 'icon' => 'classifieds'],
        ['label' => 'Agenda', 'route' => 'admin.events.index', 'active' => request()->routeIs('admin.events.*'), 'icon' => 'calendar'],
        ['label' => 'Turismo', 'route' => 'admin.pages.index', 'params' => ['secao' => 'tourism'], 'active' => request()->routeIs('admin.pages.*') && $isTourismPage, 'icon' => 'tourism'],
        ['label' => 'Páginas', 'route' => 'admin.pages.index', 'active' => request()->routeIs('admin.pages.*') && ! $isTourismPage, 'icon' => 'history'],
        ['label' => 'Usuários', 'route' => 'admin.users.index', 'active' => request()->routeIs('admin.users.*'), 'icon' => 'users'],
        ['label' => 'Configurações', 'route' => 'admin.settings.edit', 'active' => request()->routeIs('admin.settings.*'), 'icon' => 'settings'],
    ];

    $icon = function (string $name): string {
        return match ($name) {
            'dashboard' => '<path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25 2.25H6A2.25 2.25 0 0 1 3.75 18v-2.25ZM13.5 6a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25a2.25 2.25 0 0 1-2.25-2.25V6ZM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 18 20.25h-2.25A2.25 2.25 0 0 1 13.5 18v-2.25Z" />',
            'guide' => '<path stroke-linecap="round" stroke-linejoin="round" d="M9 6.75V15m6-6v8.25m.503 3.498 4.875-2.437c.381-.19.622-.58.622-1.006V4.82c0-.836-.88-1.38-1.628-1.006l-3.869 1.934c-.317.159-.69.159-1.006 0L9.503 3.252a1.125 1.125 0 0 0-1.006 0L3.622 5.689C3.24 5.88 3 6.27 3 6.695V19.18c0 .836.88 1.38 1.628 1.006l3.869-1.934c.317-.159.69-.159 1.006 0l4.994 2.497c.317.158.69.158 1.006 0Z" />',
            'business' => '<path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 0 1 .75-.75h3a.75.75 0 0 1 .75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349M3.75 21V9.349m0 0a3.001 3.001 0 0 0 3.75-.615A2.993 2.993 0 0 0 9.75 9.75c.896 0 1.7-.393 2.25-1.016a2.993 2.993 0 0 0 2.25 1.016c.896 0 1.7-.393 2.25-1.015a3.001 3.001 0 0 0 3.75.614m-16.5 0a3.004 3.004 0 0 1-.621-4.72l1.189-1.19A1.5 1.5 0 0 1 5.378 3h13.243a1.5 1.5 0 0 1 1.06.44l1.19 1.189a3 3 0 0 1-.621 4.72M6.75 18h3.75a.75.75 0 0 0 .75-.75V13.5a.75.75 0 0 0-.75-.75H6.75a.75.75 0 0 0-.75.75v3.75c0 .414.336.75.75.75Z" />',
            'classifieds' => '<path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 0 0 3 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 0 0 5.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 0 0 9.568 3Z" /><path stroke-linecap="round" stroke-linejoin="round" d="M6 6h.008v.008H6V6Z" />',
            'calendar' => '<path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />',
            'history' => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25" />',
            'tourism' => '<path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" /><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />',
            'users' => '<path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />',
            'settings' => '<path stroke-linecap="round" stroke-linejoin="round" d="M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.325.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 0 1 1.37.49l1.296 2.247a1.125 1.125 0 0 1-.26 1.431l-1.003.827c-.293.241-.438.613-.43.992a7.723 7.723 0 0 1 0 .255c-.008.378.137.75.43.991l1.004.827c.424.35.534.955.26 1.43l-1.298 2.247a1.125 1.125 0 0 1-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.47 6.47 0 0 1-.22.128c-.331.183-.581.495-.644.869l-.213 1.281c-.09.543-.56.94-1.11.94h-2.594c-.55 0-1.019-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 0 1-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 0 1-1.369-.49l-1.297-2.247a1.125 1.125 0 0 1 .26-1.431l1.004-.827c.292-.24.437-.613.43-.991a6.932 6.932 0 0 1 0-.255c.007-.38-.138-.751-.43-.992l-1.004-.827a1.125 1.125 0 0 1-.26-1.43l1.297-2.247a1.125 1.125 0 0 1 1.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.086.22-.128.332-.183.582-.495.644-.869l.214-1.28Z" /><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />',
            'star' => '<path stroke-linecap="round" stroke-linejoin="round" d="M11.48 3.499a.562.562 0 0 1 1.04 0l2.125 5.111a.563.563 0 0 0 .475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 0 0-.182.557l1.285 5.385a.562.562 0 0 1-.84.61l-4.725-2.885a.562.562 0 0 0-.586 0L6.982 20.54a.562.562 0 0 1-.84-.61l1.285-5.386a.562.562 0 0 0-.182-.557l-4.204-3.602a.562.562 0 0 1 .321-.988l5.518-.442a.563.563 0 0 0 .475-.345L11.48 3.5Z" />',
            'flag' => '<path stroke-linecap="round" stroke-linejoin="round" d="M3 3v1.5M3 21v-6m0 0 2.77-.693a9 9 0 0 1 6.208.682l.108.054a9 9 0 0 0 6.086.71l3.114-.732a48.524 48.524 0 0 1-.005-10.499l-3.11.732a9 9 0 0 1-6.085-.711l-.108-.054a9 9 0 0 0-6.208-.682L3 4.5M3 15V4.5" />',
            'envelope' => '<path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75" />',
            default => '',
        };
    };
@endphp

<aside
    id="menu-admin"
    class="fixed inset-y-0 left-0 z-50 w-72 shrink-0 -translate-x-full transform border-r border-slate-800 bg-slate-950 transition-[transform,width] duration-200 ease-out lg:static lg:translate-x-0"
    :class="{ 'translate-x-0': sidebarOpen, '-translate-x-full': !sidebarOpen, 'lg:w-20': collapsed }"
    aria-label="Menu administrativo"
>
    <div class="flex h-full flex-col">
        <div class="flex h-20 items-center gap-3 border-b border-slate-800 px-6" :class="collapsed ? 'lg:justify-center lg:px-0' : ''">
            <a href="{{ route('home') }}" aria-label="Tem em Jarinu, voltar ao site">
                <span :class="collapsed ? 'lg:hidden' : ''"><x-logo dark /></span>
                <span class="hidden" :class="collapsed ? 'lg:inline-flex' : ''"><x-logo dark compact /></span>
            </a>
        </div>

        <nav class="flex-1 overflow-y-auto px-4 py-6" :class="collapsed ? 'lg:px-3' : ''" aria-label="Áreas administrativas">
            <p class="px-3 text-xs font-semibold uppercase tracking-[0.2em] text-slate-500" :class="collapsed ? 'lg:sr-only' : ''">Gestão</p>
            <ul class="mt-4 space-y-1">
                @foreach ($navigation as $item)
                    <li>
                        @if ($item['active'] ?? false)
                            <a href="{{ route($item['route'], $item['params'] ?? []) }}" title="{{ $item['label'] }}" :class="collapsed ? 'lg:justify-center lg:px-0' : ''" class="flex items-center gap-3 rounded-lg bg-brand-800/30 px-3 py-2.5 text-sm font-semibold text-white ring-1 ring-inset ring-brand-700/40">
                                <svg class="h-5 w-5 shrink-0 text-brand-300" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">{!! $icon($item['icon']) !!}</svg>
                                <span :class="collapsed ? 'lg:sr-only' : ''">{{ $item['label'] }}</span>
                            </a>
                        @elseif (isset($item['route']))
                            <a href="{{ route($item['route'], $item['params'] ?? []) }}" title="{{ $item['label'] }}" :class="collapsed ? 'lg:justify-center lg:px-0' : ''" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-slate-400 transition hover:bg-slate-900 hover:text-white">
                                <svg class="h-5 w-5 shrink-0 text-slate-500" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">{!! $icon($item['icon']) !!}</svg>
                                <span :class="collapsed ? 'lg:sr-only' : ''">{{ $item['label'] }}</span>
                            </a>
                        @else
                            <span class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-slate-400" aria-disabled="true">
                                <svg class="h-5 w-5 shrink-0 text-slate-500" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">{!! $icon($item['icon']) !!}</svg>
                                <span class="flex-1">{{ $item['label'] }}</span>
                                @if ($item['soon'] ?? false)
                                    <span class="rounded-full bg-slate-800 px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wide text-slate-400">Em breve</span>
                                @endif
                            </span>
                        @endif
                    </li>
                @endforeach
            </ul>
        </nav>

        <div class="border-t border-slate-800 p-4" :class="collapsed ? 'lg:hidden' : ''">
            <div class="rounded-xl bg-slate-900 p-4">
                <p class="text-xs font-semibold uppercase tracking-[0.16em] text-slate-500">Conta</p>
                <p class="mt-2 truncate text-sm font-semibold text-white">{{ Auth::user()->name }}</p>
                <p class="truncate text-xs text-slate-400">{{ Auth::user()->email }}</p>
            </div>
        </div>
    </div>
</aside>
