<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-xs font-semibold uppercase tracking-[0.22em] text-slate-500">Gestion Interne</p>
            <h2 class="mt-1 text-2xl font-semibold leading-tight text-slate-900">Dashboard</h2>
        </div>
    </x-slot>

    @php
        $totals = $summary['totals'];
        $formatAmount = fn ($amount) => number_format((float) $amount, 2, ',', ' ') . ' MAD';

        $cards = [
            [
                'label' => 'Total Charges',
                'value' => $formatAmount($totals['period_expenses']),
                'icon' => 'fas fa-arrow-trend-down',
                'icon_bg' => 'bg-rose-50',
                'icon_text' => 'text-rose-600',
            ],
            [
                'label' => 'Total Revenus',
                'value' => $formatAmount($totals['period_revenues']),
                'icon' => 'fas fa-arrow-trend-up',
                'icon_bg' => 'bg-emerald-50',
                'icon_text' => 'text-emerald-600',
            ],
            [
                'label' => 'Resultat Net',
                'value' => $formatAmount($totals['period_net']),
                'icon' => 'fas fa-scale-balanced',
                'icon_bg' => 'bg-sky-50',
                'icon_text' => $totals['period_net'] >= 0 ? 'text-sky-700' : 'text-rose-700',
            ],
            [
                'label' => 'Operations',
                'value' => number_format($totals['period_operations']),
                'icon' => 'fas fa-receipt',
                'icon_bg' => 'bg-slate-100',
                'icon_text' => 'text-slate-600',
            ],
        ];

        $quickActions = [
            ['label' => 'Nouvelle charge', 'route' => route('admin.internal-management.expenses.create'), 'icon' => 'fas fa-arrow-trend-down'],
            ['label' => 'Nouveau revenu', 'route' => route('admin.internal-management.revenues.create'), 'icon' => 'fas fa-arrow-trend-up'],
            ['label' => 'Voir rapports', 'route' => route('admin.internal-management.reports.index'), 'icon' => 'fas fa-chart-line'],
        ];
    @endphp

    <div class="bg-slate-100/90 py-10 sm:py-14">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-4xl">
                <section class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-2 2xl:grid-cols-4">
                    @foreach($cards as $card)
                        <article class="flex min-h-[152px] flex-col justify-between rounded-2xl border border-slate-200 bg-white p-5 shadow-sm shadow-slate-200/50">
                            <div class="flex items-start justify-between gap-4">
                                <p class="text-[11px] font-semibold uppercase tracking-[0.18em] text-slate-500">{{ $card['label'] }}</p>
                                <div class="flex h-10 w-10 items-center justify-center rounded-xl {{ $card['icon_bg'] }} {{ $card['icon_text'] }}">
                                    <i class="{{ $card['icon'] }} text-sm"></i>
                                </div>
                            </div>
                            <div class="mt-6">
                                <p class="text-2xl font-semibold tracking-tight text-slate-950 sm:text-[1.9rem]">{{ $card['value'] }}</p>
                            </div>
                        </article>
                    @endforeach
                </section>

                <section class="mt-5 rounded-2xl border border-white/15 bg-[#7C3AED] px-5 py-5 shadow-sm shadow-violet-900/20 sm:px-6 sm:py-6">
                    <div class="flex flex-col gap-5">
                        <div>
                            <h3 class="text-base font-semibold text-white">Actions rapides</h3>
                            <p class="mt-1 text-sm text-[#EDE9FE]">Acces directs aux operations les plus frequentes.</p>
                        </div>
                        <div class="grid grid-cols-1 gap-3 md:grid-cols-3">
                            @foreach($quickActions as $action)
                                <a href="{{ $action['route'] }}" class="flex min-h-[92px] items-center justify-between rounded-xl border border-white/20 bg-[rgba(255,255,255,0.10)] px-4 py-4 text-white transition hover:bg-[rgba(255,255,255,0.18)] hover:border-white/30">
                                    <div>
                                        <p class="text-sm font-semibold text-white">{{ $action['label'] }}</p>
                                        <p class="mt-1 text-xs text-[#EDE9FE]">Acceder</p>
                                    </div>
                                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-[rgba(255,255,255,0.12)] text-white">
                                        <i class="{{ $action['icon'] }} text-sm"></i>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </div>
</x-app-layout>

