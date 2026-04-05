@php
    $role = auth()->user()->role ?? null;

    $homeRoute = match ($role) {
        'admin' => route('dashboard'),
        'chef' => route('chef.dashboard'),
        default => route('pos.index'),
    };

    $totalIngredientAlerts = ($lowStockBadgeCount ?? 0) + ($criticalStockBadgeCount ?? 0);
    $totalProductAlerts = ($productLowStockBadgeCount ?? 0) + ($productOutOfStockBadgeCount ?? 0);

    $ingredientAlertHref = route('ingredients.index');

    $productAlertHref = match ($role) {
        'admin' => route('products.index'),
        'chef' => Route::has('kitchen-production.create') ? route('kitchen-production.create') : route('chef.dashboard'),
        'cashier' => route('pos.index'),
        default => $homeRoute,
    };

    $adminOverviewLinks = [
        [
            'label' => 'Dashboard',
            'href' => route('dashboard'),
            'active' => request()->routeIs('dashboard'),
        ],
        [
            'label' => 'POS',
            'href' => route('pos.index'),
            'active' => request()->routeIs('pos.index'),
            'primary' => true,
        ],
    ];

    $adminOperationsLinks = [
        [
            'label' => 'Products',
            'href' => route('products.index'),
            'active' => request()->routeIs('products.*'),
        ],
        [
            'label' => 'Product Adjustment',
            'href' => route('product-adjustment.create'),
            'active' => request()->routeIs('product-adjustment.create') || request()->routeIs('product-adjustment.history'),
        ],
        [
            'label' => 'Ingredients',
            'href' => route('ingredients.index'),
            'active' => request()->routeIs('ingredients.*'),
        ],
        [
            'label' => 'Stock In',
            'href' => route('stock-in.create'),
            'active' => request()->routeIs('stock-in.*'),
        ],
        [
            'label' => 'Inventory Adjustment',
            'href' => route('inventory-adjustment.create'),
            'active' => request()->routeIs('inventory-adjustment.*'),
        ],
        [
            'label' => 'Kitchen Production',
            'href' => route('kitchen-production.create'),
            'active' => request()->routeIs('kitchen-production.*'),
        ],
        [
            'label' => 'Production History',
            'href' => route('kitchen-production.history'),
            'active' => request()->routeIs('kitchen-production.history'),
        ],
    ];

    $adminPeopleLinks = [
        [
            'label' => 'Cashiers',
            'href' => route('cashiers.index'),
            'active' => request()->routeIs('cashiers.*'),
        ],
        [
            'label' => 'Chefs',
            'href' => route('chefs.index'),
            'active' => request()->routeIs('chefs.*'),
        ],
    ];

    $adminReportLinks = [
        [
            'label' => 'Sales Report',
            'href' => route('reports.sales'),
            'active' => request()->routeIs('reports.sales') || request()->routeIs('reports.sales.pdf') || request()->routeIs('reports.sales.show'),
        ],
        [
            'label' => 'Inventory Audit',
            'href' => route('reports.inventory-audit'),
            'active' => request()->routeIs('reports.inventory-audit'),
        ],
        [
            'label' => 'Inventory Logs',
            'href' => route('inventory-logs.index'),
            'active' => request()->routeIs('inventory-logs.*'),
        ],
        [
            'label' => 'Activity Logs',
            'href' => route('activity-logs.index'),
            'active' => request()->routeIs('activity-logs.*'),
        ],
    ];

    $chefLinks = [
        [
            'label' => 'Chef Dashboard',
            'href' => route('chef.dashboard'),
            'active' => request()->routeIs('chef.dashboard'),
        ],
        [
            'label' => 'Ingredients',
            'href' => route('ingredients.index'),
            'active' => request()->routeIs('ingredients.*'),
        ],
        [
            'label' => 'Stock In',
            'href' => route('stock-in.create'),
            'active' => request()->routeIs('stock-in.*'),
        ],
        [
            'label' => 'Inventory Adjustment',
            'href' => route('inventory-adjustment.create'),
            'active' => request()->routeIs('inventory-adjustment.*'),
        ],
        [
            'label' => 'Kitchen Production',
            'href' => route('kitchen-production.create'),
            'active' => request()->routeIs('kitchen-production.create'),
        ],
        [
            'label' => 'Production History',
            'href' => route('kitchen-production.history'),
            'active' => request()->routeIs('kitchen-production.history'),
        ],
    ];

    $cashierLinks = [
        [
            'label' => 'POS',
            'href' => route('pos.index'),
            'active' => request()->routeIs('pos.index'),
            'primary' => true,
        ],
    ];

    $operationsActive = collect($adminOperationsLinks)->contains(fn ($item) => $item['active']);
    $peopleActive = collect($adminPeopleLinks)->contains(fn ($item) => $item['active']);
    $reportsActive = collect($adminReportLinks)->contains(fn ($item) => $item['active']);
@endphp

<nav x-data="{ mobileOpen: false }" class="sticky top-0 z-40 border-b border-slate-200 bg-white shadow-sm">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex h-16 items-center justify-between gap-4">
            <div class="flex items-center gap-4 min-w-0">
                <a href="{{ $homeRoute }}" class="shrink-0 flex items-center">
                    <x-application-logo class="block h-9 w-auto fill-current text-slate-800" />
                </a>

                <div class="hidden lg:flex lg:items-center lg:gap-2">
                    @if($role === 'admin')
                        @foreach($adminOverviewLinks as $link)
                            <a href="{{ $link['href'] }}"
                               class="inline-flex items-center rounded-xl px-4 py-2 text-sm font-medium transition {{ ($link['primary'] ?? false)
                                    ? (($link['active'] ?? false) ? 'border border-slate-900 bg-slate-900 text-white' : 'border border-slate-900 bg-slate-900 text-white hover:bg-slate-800')
                                    : (($link['active'] ?? false) ? 'border border-blue-200 bg-blue-50 text-blue-700' : 'border border-transparent text-slate-700 hover:bg-slate-100') }}">
                                {{ $link['label'] }}
                            </a>
                        @endforeach

                        <x-dropdown align="left" width="64">
                            <x-slot name="trigger">
                                <button type="button"
                                    class="inline-flex items-center gap-2 rounded-xl px-4 py-2 text-sm font-medium transition {{ $operationsActive ? 'border border-blue-200 bg-blue-50 text-blue-700' : 'border border-transparent text-slate-700 hover:bg-slate-100' }}">
                                    <span>Operations</span>
                                    <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 011.08 1.04l-4.25 4.51a.75.75 0 01-1.08 0l-4.25-4.51a.75.75 0 01.02-1.06z" clip-rule="evenodd"/>
                                    </svg>
                                </button>
                            </x-slot>

                            <x-slot name="content">
                                <div class="px-2 py-2">
                                    @foreach($adminOperationsLinks as $link)
                                        <a href="{{ $link['href'] }}"
                                           class="flex items-center rounded-xl px-3 py-2.5 text-sm transition {{ $link['active'] ? 'bg-blue-50 font-semibold text-blue-700' : 'text-slate-700 hover:bg-slate-100' }}">
                                            {{ $link['label'] }}
                                        </a>
                                    @endforeach
                                </div>
                            </x-slot>
                        </x-dropdown>

                        <x-dropdown align="left" width="56">
                            <x-slot name="trigger">
                                <button type="button"
                                    class="inline-flex items-center gap-2 rounded-xl px-4 py-2 text-sm font-medium transition {{ $peopleActive ? 'border border-blue-200 bg-blue-50 text-blue-700' : 'border border-transparent text-slate-700 hover:bg-slate-100' }}">
                                    <span>Users</span>
                                    <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 011.08 1.04l-4.25 4.51a.75.75 0 01-1.08 0l-4.25-4.51a.75.75 0 01.02-1.06z" clip-rule="evenodd"/>
                                    </svg>
                                </button>
                            </x-slot>

                            <x-slot name="content">
                                <div class="px-2 py-2">
                                    @foreach($adminPeopleLinks as $link)
                                        <a href="{{ $link['href'] }}"
                                           class="flex items-center rounded-xl px-3 py-2.5 text-sm transition {{ $link['active'] ? 'bg-blue-50 font-semibold text-blue-700' : 'text-slate-700 hover:bg-slate-100' }}">
                                            {{ $link['label'] }}
                                        </a>
                                    @endforeach
                                </div>
                            </x-slot>
                        </x-dropdown>

                        <x-dropdown align="left" width="64">
                            <x-slot name="trigger">
                                <button type="button"
                                    class="inline-flex items-center gap-2 rounded-xl px-4 py-2 text-sm font-medium transition {{ $reportsActive ? 'border border-blue-200 bg-blue-50 text-blue-700' : 'border border-transparent text-slate-700 hover:bg-slate-100' }}">
                                    <span>Reports</span>
                                    <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 011.08 1.04l-4.25 4.51a.75.75 0 01-1.08 0l-4.25-4.51a.75.75 0 01.02-1.06z" clip-rule="evenodd"/>
                                    </svg>
                                </button>
                            </x-slot>

                            <x-slot name="content">
                                <div class="px-2 py-2">
                                    @foreach($adminReportLinks as $link)
                                        <a href="{{ $link['href'] }}"
                                           class="flex items-center rounded-xl px-3 py-2.5 text-sm transition {{ $link['active'] ? 'bg-blue-50 font-semibold text-blue-700' : 'text-slate-700 hover:bg-slate-100' }}">
                                            {{ $link['label'] }}
                                        </a>
                                    @endforeach
                                </div>
                            </x-slot>
                        </x-dropdown>
                    @endif

                    @if($role === 'chef')
                        @foreach($chefLinks as $link)
                            <a href="{{ $link['href'] }}"
                               class="inline-flex items-center rounded-xl px-4 py-2 text-sm font-medium transition {{ $link['active'] ? 'border border-blue-200 bg-blue-50 text-blue-700' : 'border border-transparent text-slate-700 hover:bg-slate-100' }}">
                                {{ $link['label'] }}
                            </a>
                        @endforeach
                    @endif

                    @if($role === 'cashier')
                        @foreach($cashierLinks as $link)
                            <a href="{{ $link['href'] }}"
                               class="inline-flex items-center rounded-xl px-4 py-2 text-sm font-medium transition {{ ($link['active'] ?? false) ? 'border border-slate-900 bg-slate-900 text-white' : 'border border-slate-900 bg-slate-900 text-white hover:bg-slate-800' }}">
                                {{ $link['label'] }}
                            </a>
                        @endforeach
                    @endif
                </div>
            </div>

            <div class="hidden sm:flex sm:items-center sm:gap-3">
                @if(in_array($role, ['admin', 'chef']) && ($totalIngredientAlerts > 0 || $totalProductAlerts > 0))
                    <x-dropdown align="right" width="72">
                        <x-slot name="trigger">
                            <button type="button" class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-white px-3 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50 transition">
                                <span>Alerts</span>
                                <span class="inline-flex min-w-[24px] items-center justify-center rounded-full bg-red-600 px-2 py-0.5 text-xs font-bold text-white">
                                    {{ $totalIngredientAlerts + $totalProductAlerts }}
                                </span>
                                <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 011.08 1.04l-4.25 4.51a.75.75 0 01-1.08 0l-4.25-4.51a.75.75 0 01.02-1.06z" clip-rule="evenodd"/>
                                </svg>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            <div class="px-2 py-2">
                                <a href="{{ $ingredientAlertHref }}"
                                   class="flex items-center justify-between rounded-xl px-3 py-2.5 text-sm text-slate-700 hover:bg-slate-100 transition">
                                    <span>Ingredient Alerts</span>
                                    <span class="inline-flex min-w-[24px] items-center justify-center rounded-full bg-red-100 px-2 py-0.5 text-xs font-bold text-red-700">
                                        {{ $totalIngredientAlerts }}
                                    </span>
                                </a>

                                <a href="{{ $productAlertHref }}"
                                   class="mt-1 flex items-center justify-between rounded-xl px-3 py-2.5 text-sm text-slate-700 hover:bg-slate-100 transition">
                                    <span>{{ $role === 'chef' ? 'Production Alerts' : 'Product Alerts' }}</span>
                                    <span class="inline-flex min-w-[24px] items-center justify-center rounded-full bg-orange-100 px-2 py-0.5 text-xs font-bold text-orange-700">
                                        {{ $totalProductAlerts }}
                                    </span>
                                </a>
                            </div>
                        </x-slot>
                    </x-dropdown>
                @endif

                <x-dropdown align="right" width="60">
                    <x-slot name="trigger">
                        <button type="button" class="inline-flex items-center gap-3 rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50 transition">
                            <div class="text-left leading-tight">
                                <div class="font-semibold">{{ Auth::user()->name }}</div>
                                <div class="text-[11px] uppercase tracking-[0.14em] text-slate-400">{{ Auth::user()->role }}</div>
                            </div>

                            <svg class="h-4 w-4 text-slate-500" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 011.08 1.04l-4.25 4.51a.75.75 0 01-1.08 0l-4.25-4.51a.75.75 0 01.02-1.06z" clip-rule="evenodd"/>
                            </svg>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <div class="px-2 py-2">
                            <a href="{{ route('profile.edit') }}"
                               class="flex items-center rounded-xl px-3 py-2.5 text-sm text-slate-700 hover:bg-slate-100 transition">
                                Profile
                            </a>

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit"
                                    class="mt-1 flex w-full items-center rounded-xl px-3 py-2.5 text-left text-sm text-slate-700 hover:bg-slate-100 transition">
                                    Log Out
                                </button>
                            </form>
                        </div>
                    </x-slot>
                </x-dropdown>
            </div>

            <div class="flex items-center lg:hidden">
                <button type="button"
                        @click="mobileOpen = !mobileOpen"
                        class="inline-flex items-center justify-center rounded-xl p-2 text-slate-500 hover:bg-slate-100 hover:text-slate-700 transition">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{ 'hidden': mobileOpen, 'inline-flex': !mobileOpen }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{ 'hidden': !mobileOpen, 'inline-flex': mobileOpen }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <div x-cloak x-show="mobileOpen" class="border-t border-slate-200 bg-white lg:hidden">
        <div class="space-y-2 px-4 py-4">
            @if($role === 'admin')
                <div class="px-3 text-[11px] font-bold uppercase tracking-[0.18em] text-slate-400">Overview</div>
                @foreach($adminOverviewLinks as $link)
                    <a href="{{ $link['href'] }}"
                       class="block rounded-xl px-4 py-2.5 text-sm font-medium transition {{ ($link['primary'] ?? false)
                            ? 'bg-slate-900 text-white hover:bg-slate-800'
                            : (($link['active'] ?? false) ? 'bg-blue-50 text-blue-700' : 'text-slate-700 hover:bg-slate-100') }}">
                        {{ $link['label'] }}
                    </a>
                @endforeach

                <div class="mt-3 px-3 text-[11px] font-bold uppercase tracking-[0.18em] text-slate-400">Operations</div>
                @foreach($adminOperationsLinks as $link)
                    <a href="{{ $link['href'] }}"
                       class="block rounded-xl px-4 py-2.5 text-sm font-medium transition {{ $link['active'] ? 'bg-blue-50 text-blue-700' : 'text-slate-700 hover:bg-slate-100' }}">
                        {{ $link['label'] }}
                    </a>
                @endforeach

                <div class="mt-3 px-3 text-[11px] font-bold uppercase tracking-[0.18em] text-slate-400">Users</div>
                @foreach($adminPeopleLinks as $link)
                    <a href="{{ $link['href'] }}"
                       class="block rounded-xl px-4 py-2.5 text-sm font-medium transition {{ $link['active'] ? 'bg-blue-50 text-blue-700' : 'text-slate-700 hover:bg-slate-100' }}">
                        {{ $link['label'] }}
                    </a>
                @endforeach

                <div class="mt-3 px-3 text-[11px] font-bold uppercase tracking-[0.18em] text-slate-400">Reports</div>
                @foreach($adminReportLinks as $link)
                    <a href="{{ $link['href'] }}"
                       class="block rounded-xl px-4 py-2.5 text-sm font-medium transition {{ $link['active'] ? 'bg-blue-50 text-blue-700' : 'text-slate-700 hover:bg-slate-100' }}">
                        {{ $link['label'] }}
                    </a>
                @endforeach
            @endif

            @if($role === 'chef')
                <div class="px-3 text-[11px] font-bold uppercase tracking-[0.18em] text-slate-400">Kitchen</div>
                @foreach($chefLinks as $link)
                    <a href="{{ $link['href'] }}"
                       class="block rounded-xl px-4 py-2.5 text-sm font-medium transition {{ $link['active'] ? 'bg-blue-50 text-blue-700' : 'text-slate-700 hover:bg-slate-100' }}">
                        {{ $link['label'] }}
                    </a>
                @endforeach
            @endif

            @if($role === 'cashier')
                <div class="px-3 text-[11px] font-bold uppercase tracking-[0.18em] text-slate-400">Cashier</div>
                @foreach($cashierLinks as $link)
                    <a href="{{ $link['href'] }}"
                       class="block rounded-xl px-4 py-2.5 text-sm font-medium text-white bg-slate-900 hover:bg-slate-800 transition">
                        {{ $link['label'] }}
                    </a>
                @endforeach
            @endif

            @if(in_array($role, ['admin', 'chef']) && ($totalIngredientAlerts > 0 || $totalProductAlerts > 0))
                <div class="mt-3 px-3 text-[11px] font-bold uppercase tracking-[0.18em] text-slate-400">Alerts</div>
                <a href="{{ $ingredientAlertHref }}"
                   class="flex items-center justify-between rounded-xl px-4 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-100 transition">
                    <span>Ingredient Alerts</span>
                    <span class="inline-flex min-w-[24px] items-center justify-center rounded-full bg-red-100 px-2 py-0.5 text-xs font-bold text-red-700">
                        {{ $totalIngredientAlerts }}
                    </span>
                </a>
                <a href="{{ $productAlertHref }}"
                   class="flex items-center justify-between rounded-xl px-4 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-100 transition">
                    <span>{{ $role === 'chef' ? 'Production Alerts' : 'Product Alerts' }}</span>
                    <span class="inline-flex min-w-[24px] items-center justify-center rounded-full bg-orange-100 px-2 py-0.5 text-xs font-bold text-orange-700">
                        {{ $totalProductAlerts }}
                    </span>
                </a>
            @endif
        </div>

        <div class="border-t border-slate-200 bg-slate-50 px-4 py-4">
            <div class="font-semibold text-slate-800">{{ Auth::user()->name }}</div>
            <div class="text-sm text-slate-500">{{ Auth::user()->email }}</div>
            <div class="mt-1 text-[11px] font-semibold uppercase tracking-[0.18em] text-slate-400">{{ Auth::user()->role }}</div>

            <div class="mt-3 space-y-2">
                <a href="{{ route('profile.edit') }}"
                   class="block rounded-xl px-4 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-100 transition">
                    Profile
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="block w-full rounded-xl px-4 py-2.5 text-left text-sm font-medium text-slate-700 hover:bg-slate-100 transition">
                        Log Out
                    </button>
                </form>
            </div>
        </div>
    </div>
</nav>