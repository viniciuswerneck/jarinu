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
                                <x-admin.icon :name="$item['icon']" class="h-5 w-5 shrink-0 text-brand-300" />
                                <span :class="collapsed ? 'lg:sr-only' : ''">{{ $item['label'] }}</span>
                            </a>
                        @elseif (isset($item['route']))
                            <a href="{{ route($item['route'], $item['params'] ?? []) }}" title="{{ $item['label'] }}" :class="collapsed ? 'lg:justify-center lg:px-0' : ''" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-slate-400 transition hover:bg-slate-900 hover:text-white">
                                <x-admin.icon :name="$item['icon']" class="h-5 w-5 shrink-0 text-slate-500" />
                                <span :class="collapsed ? 'lg:sr-only' : ''">{{ $item['label'] }}</span>
                            </a>
                        @else
                            <span class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-slate-400" aria-disabled="true">
                                <x-admin.icon :name="$item['icon']" class="h-5 w-5 shrink-0 text-slate-500" />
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
