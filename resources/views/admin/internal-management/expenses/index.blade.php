<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">Charges</h2>
                <p class="text-sm text-gray-500 mt-1">Suivi complet des charges de l'entreprise.</p>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('admin.internal-management.expenses.export.excel', request()->query()) }}" class="inline-flex items-center px-4 py-2.5 border border-gray-300 rounded-lg text-sm font-semibold text-gray-700 hover:bg-gray-50">Export Excel</a>
                <a href="{{ route('admin.internal-management.expenses.print', request()->query()) }}" target="_blank" class="inline-flex items-center px-4 py-2.5 border border-gray-300 rounded-lg text-sm font-semibold text-gray-700 hover:bg-gray-50">Export PDF</a>
                <a href="{{ route('admin.internal-management.expenses.create') }}" class="inline-flex items-center px-5 py-2.5 ml-4 bg-red-600 hover:bg-red-700 text-white rounded-lg font-semibold shadow-sm">Ajouter une charge</a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if(session('success'))
                <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg">{{ session('error') }}</div>
            @endif

            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <form method="GET" class="grid grid-cols-1 md:grid-cols-3 xl:grid-cols-4 gap-4">
                    <input type="text" name="search" value="{{ $filters['search'] ?? '' }}" placeholder="Reference ou titre" class="border border-gray-300 rounded-lg px-4 py-2 text-sm">
                    <select name="status" class="border border-gray-300 rounded-lg px-4 py-2 text-sm">
                        <option value="">Tous les statuts</option>
                        @foreach($statuses as $status)
                            <option value="{{ $status }}" @selected(($filters['status'] ?? '') === $status)>{{ ucfirst($status) }}</option>
                        @endforeach
                    </select>
                    <select name="financial_category_id" class="border border-gray-300 rounded-lg px-4 py-2 text-sm">
                        <option value="">Toutes les categories</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" @selected((string) ($filters['financial_category_id'] ?? '') === (string) $category->id)>{{ $category->name }}</option>
                        @endforeach
                    </select>
                    <select name="supplier_id" class="border border-gray-300 rounded-lg px-4 py-2 text-sm">
                        <option value="">Tous les fournisseurs</option>
                        @foreach($suppliers as $supplier)
                            <option value="{{ $supplier->id }}" @selected((string) ($filters['supplier_id'] ?? '') === (string) $supplier->id)>{{ $supplier->name }}</option>
                        @endforeach
                    </select>
                    <select name="payment_method_id" class="border border-gray-300 rounded-lg px-4 py-2 text-sm">
                        <option value="">Tous les paiements</option>
                        @foreach($paymentMethods as $paymentMethod)
                            <option value="{{ $paymentMethod->id }}" @selected((string) ($filters['payment_method_id'] ?? '') === (string) $paymentMethod->id)>{{ $paymentMethod->name }}</option>
                        @endforeach
                    </select>
                    <input type="date" name="date_from" value="{{ $filters['date_from'] ?? '' }}" class="border border-gray-300 rounded-lg px-4 py-2 text-sm">
                    <input type="date" name="date_to" value="{{ $filters['date_to'] ?? '' }}" class="border border-gray-300 rounded-lg px-4 py-2 text-sm">
                    <div class="flex gap-3">
                        <button class="px-4 py-2 bg-gray-900 text-white rounded-lg text-sm font-semibold">Filtrer</button>
                        <a href="{{ route('admin.internal-management.expenses.index') }}" class="px-4 py-2 border border-gray-300 rounded-lg text-sm font-semibold text-gray-700">Reinitialiser</a>
                    </div>
                </form>
                <div class="mt-4 text-sm font-semibold text-gray-700">Total de la liste : {{ number_format((float) $filteredTotal, 2, ',', ' ') }} MAD</div>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Reference</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Charge</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Date</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Montant</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Statut</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Justificatif</th>
                                <th class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 bg-white">
                            @forelse($expenses as $expense)
                                <tr>
                                    <td class="px-6 py-4 text-sm text-gray-600">{{ $expense->reference }}</td>
                                    <td class="px-6 py-4">
                                        <div class="font-semibold text-gray-900">{{ $expense->title }}</div>
                                        <div class="text-sm text-gray-500">{{ $expense->category?->name }} @if($expense->supplier) · {{ $expense->supplier->name }} @endif</div>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-600">{{ optional($expense->expense_date)->format('d/m/Y') }}</td>
                                    <td class="px-6 py-4 text-sm font-semibold text-gray-900">{{ number_format((float) $expense->amount, 2, ',', ' ') }} MAD</td>
                                    <td class="px-6 py-4">
                                        <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $expense->status === 'paid' ? 'bg-green-50 text-green-700' : ($expense->status === 'cancelled' ? 'bg-red-50 text-red-700' : 'bg-amber-50 text-amber-700') }}">{{ ucfirst($expense->status) }}</span>
                                    </td>
                                    <td class="px-6 py-4 text-sm">
                                        @if($expense->attachment_path)
                                            <div class="flex flex-col gap-1">
                                                <a href="{{ $expense->attachmentUrl() }}" target="_blank" class="text-blue-600 hover:text-blue-800 font-semibold">Ouvrir</a>
                                                <a href="{{ $expense->attachmentUrl() }}" download class="text-gray-600 hover:text-gray-800 font-semibold">Telecharger</a>
                                            </div>
                                        @else
                                            <span class="text-gray-400">Aucun</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="inline-flex items-center justify-end gap-4 whitespace-nowrap">
                                            <a href="{{ route('admin.internal-management.expenses.edit', $expense) }}" class="text-blue-600 hover:text-blue-800 text-sm font-semibold">Modifier</a>
                                            <form method="POST" action="{{ route('admin.internal-management.expenses.destroy', $expense) }}" onsubmit="return confirm('Supprimer cette charge ?');" class="inline-flex">
                                                @csrf
                                                @method('DELETE')
                                                <button class="text-red-600 hover:text-red-800 text-sm font-semibold">Supprimer</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="7" class="px-6 py-10 text-center text-sm text-gray-500">Aucune charge trouvee.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="px-6 py-4">{{ $expenses->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>
