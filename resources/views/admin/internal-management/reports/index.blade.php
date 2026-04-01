<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.24em] text-slate-500">Gestion Interne</p>
                <h2 class="mt-1 text-2xl font-semibold leading-tight text-slate-900">Rapports</h2>
                <p class="mt-1 text-sm text-slate-500">Synthese consolidee des charges, revenus, categories et statuts sur la periode choisie.</p>
            </div>
            <div class="flex flex-wrap items-center gap-3">
                <a href="{{ route('admin.internal-management.reports.export', request()->query()) }}" class="inline-flex items-center gap-2 rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                    <i class="fas fa-file-csv text-xs"></i>
                    Export CSV
                </a>
                <a href="{{ route('admin.internal-management.reports.export.excel', request()->query()) }}" class="inline-flex items-center gap-2 rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-slate-800">
                    <i class="fas fa-file-excel text-xs"></i>
                    Export Excel
                </a>
                <a href="{{ route('admin.internal-management.reports.print', request()->query()) }}" target="_blank" class="inline-flex items-center gap-2 rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                    <i class="fas fa-file-pdf text-xs"></i>
                    Export PDF
                </a>
            </div>
        </div>
    </x-slot>

    @php
        $totals = $summary['totals'];
        $periodMeta = $summary['period'];
        $categoryBreakdown = $summary['category_breakdown'];
        $statusBreakdown = $summary['status_breakdown'];
        $expenses = $summary['period_expenses_list'];
        $revenues = $summary['period_revenues_list'];
        $formatAmount = fn ($amount) => number_format((float) $amount, 2, ',', ' ') . ' MAD';
    @endphp

    <div class="bg-slate-100/80 py-8 sm:py-10">
        <div class="mx-auto flex max-w-7xl flex-col gap-6 px-4 sm:px-6 lg:px-8">
            <section class="rounded-[28px] border border-slate-200 bg-white p-6 shadow-sm shadow-slate-200/60 sm:p-7">
                <form method="GET" action="{{ route('admin.internal-management.reports.index') }}" class="grid gap-4 lg:grid-cols-[1.5fr_1fr_1fr_auto]">
                    <div>
                        <label for="period" class="mb-2 block text-sm font-medium text-slate-700">Periode</label>
                        <select id="period" name="period" class="w-full rounded-xl border-slate-300 px-4 py-3 text-sm text-slate-900 shadow-sm focus:border-slate-500 focus:ring-slate-500">
                            <option value="month" @selected($period === 'month')>Ce mois</option>
                            <option value="quarter" @selected($period === 'quarter')>Ce trimestre</option>
                            <option value="year" @selected($period === 'year')>Cette annee</option>
                            <option value="custom" @selected($period === 'custom')>Periode personnalisee</option>
                        </select>
                    </div>
                    <div>
                        <label for="date_from" class="mb-2 block text-sm font-medium text-slate-700">Date debut</label>
                        <input id="date_from" type="date" name="date_from" value="{{ $dateFrom }}" class="w-full rounded-xl border-slate-300 px-4 py-3 text-sm text-slate-900 shadow-sm focus:border-slate-500 focus:ring-slate-500">
                    </div>
                    <div>
                        <label for="date_to" class="mb-2 block text-sm font-medium text-slate-700">Date fin</label>
                        <input id="date_to" type="date" name="date_to" value="{{ $dateTo }}" class="w-full rounded-xl border-slate-300 px-4 py-3 text-sm text-slate-900 shadow-sm focus:border-slate-500 focus:ring-slate-500">
                    </div>
                    <div class="flex items-end gap-3">
                        <button type="submit" class="inline-flex items-center gap-2 rounded-xl bg-slate-900 px-4 py-3 text-sm font-semibold text-white transition hover:bg-slate-800">
                            <i class="fas fa-sliders text-xs"></i>
                            Appliquer
                        </button>
                        <a href="{{ route('admin.internal-management.reports.index') }}" class="inline-flex items-center rounded-xl px-3 py-3 text-sm font-medium text-slate-500 transition hover:bg-slate-100 hover:text-slate-700">
                            Reinitialiser
                        </a>
                    </div>
                </form>
            </section>

            <section class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
                <article class="rounded-3xl border border-rose-100 bg-white p-5 shadow-sm shadow-slate-200/50">
                    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Charges</p>
                    <p class="mt-3 text-3xl font-semibold text-slate-950">{{ $formatAmount($totals['period_expenses']) }}</p>
                    <p class="mt-3 text-sm text-slate-500">{{ $periodMeta['label'] }}</p>
                </article>
                <article class="rounded-3xl border border-emerald-100 bg-white p-5 shadow-sm shadow-slate-200/50">
                    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Revenus</p>
                    <p class="mt-3 text-3xl font-semibold text-slate-950">{{ $formatAmount($totals['period_revenues']) }}</p>
                    <p class="mt-3 text-sm text-slate-500">{{ $periodMeta['label'] }}</p>
                </article>
                <article class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm shadow-slate-200/50">
                    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Resultat net</p>
                    <p class="mt-3 text-3xl font-semibold {{ $totals['period_net'] >= 0 ? 'text-emerald-700' : 'text-rose-700' }}">{{ $formatAmount($totals['period_net']) }}</p>
                    <p class="mt-3 text-sm text-slate-500">Periode filtree</p>
                </article>
                <article class="rounded-3xl border border-sky-100 bg-white p-5 shadow-sm shadow-slate-200/50">
                    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Operations</p>
                    <p class="mt-3 text-3xl font-semibold text-slate-950">{{ number_format($totals['period_operations']) }}</p>
                    <p class="mt-3 text-sm text-slate-500">{{ $periodMeta['start']->format('d/m/Y') }} au {{ $periodMeta['end']->format('d/m/Y') }}</p>
                </article>
            </section>

            <section class="grid gap-6 xl:grid-cols-[1.15fr_0.85fr]">
                <article class="rounded-[28px] border border-slate-200 bg-white p-6 shadow-sm shadow-slate-200/60 sm:p-7">
                    <div class="flex items-center justify-between gap-4">
                        <div>
                            <h3 class="text-lg font-semibold text-slate-950">Regroupement par categorie</h3>
                            <p class="mt-1 text-sm text-slate-500">Totaux encaisses et decaisses par categorie sur la periode.</p>
                        </div>
                        <div class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-600">{{ count($categoryBreakdown) }} lignes</div>
                    </div>
                    <div class="mt-6 overflow-hidden rounded-3xl border border-slate-200">
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-slate-200 text-sm">
                                <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-[0.18em] text-slate-500">
                                    <tr>
                                        <th class="px-4 py-3">Categorie</th>
                                        <th class="px-4 py-3">Type</th>
                                        <th class="px-4 py-3 text-right">Total</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-200 bg-white text-slate-700">
                                    @forelse($categoryBreakdown as $row)
                                        <tr>
                                            <td class="px-4 py-4 font-medium text-slate-900">{{ $row['label'] }}</td>
                                            <td class="px-4 py-4">
                                                <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold {{ $row['type'] === 'Charge' ? 'bg-rose-50 text-rose-700' : 'bg-emerald-50 text-emerald-700' }}">{{ $row['type'] }}</span>
                                            </td>
                                            <td class="px-4 py-4 text-right font-semibold text-slate-900">{{ $formatAmount($row['total']) }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="3" class="px-4 py-8 text-center text-sm text-slate-500">Aucune categorie active sur cette periode.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </article>

                <article class="rounded-[28px] border border-slate-200 bg-white p-6 shadow-sm shadow-slate-200/60 sm:p-7">
                    <div>
                        <h3 class="text-lg font-semibold text-slate-950">Statuts</h3>
                        <p class="mt-1 text-sm text-slate-500">Repartition des operations par statut sur la meme periode.</p>
                    </div>
                    <div class="mt-6 space-y-6">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Charges</p>
                            <div class="mt-3 space-y-2">
                                @forelse($statusBreakdown['expenses'] as $status => $count)
                                    <div class="flex items-center justify-between rounded-2xl bg-slate-50 px-4 py-3">
                                        <span class="text-sm font-medium text-slate-700">{{ ucfirst($status) }}</span>
                                        <span class="text-sm font-semibold text-slate-950">{{ $count }}</span>
                                    </div>
                                @empty
                                    <p class="mt-3 text-sm text-slate-500">Aucune charge sur cette periode.</p>
                                @endforelse
                            </div>
                        </div>
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Revenus</p>
                            <div class="mt-3 space-y-2">
                                @forelse($statusBreakdown['revenues'] as $status => $count)
                                    <div class="flex items-center justify-between rounded-2xl bg-slate-50 px-4 py-3">
                                        <span class="text-sm font-medium text-slate-700">{{ ucfirst($status) }}</span>
                                        <span class="text-sm font-semibold text-slate-950">{{ $count }}</span>
                                    </div>
                                @empty
                                    <p class="mt-3 text-sm text-slate-500">Aucun revenu sur cette periode.</p>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </article>
            </section>

            <section class="grid gap-6 xl:grid-cols-2">
                <article class="rounded-[28px] border border-slate-200 bg-white p-6 shadow-sm shadow-slate-200/60 sm:p-7">
                    <div class="flex items-center justify-between gap-4">
                        <div>
                            <h3 class="text-lg font-semibold text-slate-950">Charges filtrees</h3>
                            <p class="mt-1 text-sm text-slate-500">Dernieres charges incluses dans ce rapport.</p>
                        </div>
                        <a href="{{ route('admin.internal-management.expenses.index') }}" class="text-sm font-semibold text-rose-700 hover:text-rose-800">Voir les charges</a>
                    </div>
                    <div class="mt-6 overflow-hidden rounded-3xl border border-slate-200">
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-slate-200 text-sm">
                                <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-[0.18em] text-slate-500">
                                    <tr>
                                        <th class="px-4 py-3">Reference</th>
                                        <th class="px-4 py-3">Categorie</th>
                                        <th class="px-4 py-3 text-right">Montant</th>
                                        <th class="px-4 py-3">Date</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-200 bg-white text-slate-700">
                                    @forelse($expenses as $expense)
                                        <tr>
                                            <td class="px-4 py-4">
                                                <div class="font-medium text-slate-900">{{ $expense->reference }}</div>
                                                <div class="mt-1 text-xs text-slate-500">{{ $expense->title }}</div>
                                            </td>
                                            <td class="px-4 py-4 text-slate-500">{{ $expense->category?->name ?? 'Sans categorie' }}</td>
                                            <td class="px-4 py-4 text-right font-semibold text-rose-700">{{ $formatAmount($expense->amount) }}</td>
                                            <td class="px-4 py-4 text-slate-500">{{ optional($expense->expense_date)->format('d/m/Y') }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="px-4 py-8 text-center text-sm text-slate-500">Aucune charge sur cette periode.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </article>

                <article class="rounded-[28px] border border-slate-200 bg-white p-6 shadow-sm shadow-slate-200/60 sm:p-7">
                    <div class="flex items-center justify-between gap-4">
                        <div>
                            <h3 class="text-lg font-semibold text-slate-950">Revenus filtres</h3>
                            <p class="mt-1 text-sm text-slate-500">Derniers revenus inclus dans ce rapport.</p>
                        </div>
                        <a href="{{ route('admin.internal-management.revenues.index') }}" class="text-sm font-semibold text-emerald-700 hover:text-emerald-800">Voir les revenus</a>
                    </div>
                    <div class="mt-6 overflow-hidden rounded-3xl border border-slate-200">
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-slate-200 text-sm">
                                <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-[0.18em] text-slate-500">
                                    <tr>
                                        <th class="px-4 py-3">Reference</th>
                                        <th class="px-4 py-3">Categorie</th>
                                        <th class="px-4 py-3 text-right">Montant</th>
                                        <th class="px-4 py-3">Date</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-200 bg-white text-slate-700">
                                    @forelse($revenues as $revenue)
                                        <tr>
                                            <td class="px-4 py-4">
                                                <div class="font-medium text-slate-900">{{ $revenue->reference }}</div>
                                                <div class="mt-1 text-xs text-slate-500">{{ $revenue->title }}</div>
                                            </td>
                                            <td class="px-4 py-4 text-slate-500">{{ $revenue->category?->name ?? 'Sans categorie' }}</td>
                                            <td class="px-4 py-4 text-right font-semibold text-emerald-700">{{ $formatAmount($revenue->amount) }}</td>
                                            <td class="px-4 py-4 text-slate-500">{{ optional($revenue->revenue_date)->format('d/m/Y') }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="px-4 py-8 text-center text-sm text-slate-500">Aucun revenu sur cette periode.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </article>
            </section>
        </div>
    </div>
</x-app-layout>