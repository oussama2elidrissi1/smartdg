@php
    $items = [
        [
            'label' => 'Charges',
            'route' => 'admin.internal-management.expenses.index',
            'active' => request()->routeIs('admin.internal-management.expenses.*'),
        ],
        [
            'label' => 'Revenus',
            'route' => 'admin.internal-management.revenues.index',
            'active' => request()->routeIs('admin.internal-management.revenues.*'),
        ],
        [
            'label' => 'Taches',
            'route' => 'admin.internal-management.tasks.index',
            'active' => request()->routeIs('admin.internal-management.tasks.*'),
        ],
        [
            'label' => 'Categories',
            'route' => 'admin.internal-management.categories.index',
            'active' => request()->routeIs('admin.internal-management.categories.*'),
        ],
        [
            'label' => 'Modes de paiement',
            'route' => 'admin.internal-management.payment-methods.index',
            'active' => request()->routeIs('admin.internal-management.payment-methods.*'),
        ],
        [
            'label' => 'Clients',
            'route' => 'admin.internal-management.clients.index',
            'active' => request()->routeIs('admin.internal-management.clients.*'),
        ],
        [
            'label' => 'Fournisseurs',
            'route' => 'admin.internal-management.suppliers.index',
            'active' => request()->routeIs('admin.internal-management.suppliers.*'),
        ],
        [
            'label' => 'Rapports',
            'route' => 'admin.internal-management.reports.index',
            'active' => request()->routeIs('admin.internal-management.reports.*'),
        ],
    ];
@endphp

<div class="bg-slate-100/90 py-4">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <nav aria-label="Navigation Gestion Interne" class="rounded-2xl border border-slate-200 bg-white p-2 shadow-sm shadow-slate-200/60">
            <div class="flex flex-wrap items-center gap-2">
                @foreach ($items as $item)
                    <a
                        href="{{ route($item['route']) }}"
                        @if($item['active']) aria-current="page" @endif
                        @class([
                            'inline-flex shrink-0 items-center rounded-full px-4 py-2 text-sm font-semibold no-underline transition-colors duration-150',
                            'bg-rose-50 text-rose-700 shadow-sm hover:bg-rose-50 hover:text-rose-700' => $item['active'],
                            'text-slate-700 hover:bg-slate-100 hover:text-slate-900' => ! $item['active'],
                        ])
                    >
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </div>
        </nav>
    </div>
</div>
