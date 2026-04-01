<div class="space-y-6">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">Reference</label>
            <input type="text" value="{{ $generatedReference }}" class="w-full border border-gray-300 rounded-lg px-4 py-3 text-sm bg-gray-50" disabled>
        </div>
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">Titre *</label>
            <input type="text" name="title" value="{{ old('title', $revenue->title) }}" class="w-full border border-gray-300 rounded-lg px-4 py-3 text-sm" required>
            @error('title')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>
    </div>

    <div>
        <label class="block text-sm font-semibold text-gray-700 mb-2">Description</label>
        <textarea name="description" rows="4" class="w-full border border-gray-300 rounded-lg px-4 py-3 text-sm">{{ old('description', $revenue->description) }}</textarea>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">Montant *</label>
            <input type="number" step="0.01" name="amount" value="{{ old('amount', $revenue->amount) }}" class="w-full border border-gray-300 rounded-lg px-4 py-3 text-sm" required>
        </div>
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">Date *</label>
            <input type="date" name="revenue_date" value="{{ old('revenue_date', optional($revenue->revenue_date)->format('Y-m-d') ?: $revenue->revenue_date) }}" class="w-full border border-gray-300 rounded-lg px-4 py-3 text-sm" required>
        </div>
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">Categorie *</label>
            <select name="financial_category_id" class="w-full border border-gray-300 rounded-lg px-4 py-3 text-sm" required>
                <option value="">Selectionner</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" @selected((string) old('financial_category_id', $revenue->financial_category_id) === (string) $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">Statut *</label>
            <select name="status" class="w-full border border-gray-300 rounded-lg px-4 py-3 text-sm">
                @foreach($statuses as $status)
                    <option value="{{ $status }}" @selected(old('status', $revenue->status) === $status)>{{ ucfirst($status) }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">Client</label>
            <select name="client_id" class="w-full border border-gray-300 rounded-lg px-4 py-3 text-sm">
                <option value="">Aucun</option>
                @foreach($clients as $client)
                    <option value="{{ $client->id }}" @selected((string) old('client_id', $revenue->client_id) === (string) $client->id)>{{ $client->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">Mode de paiement</label>
            <select name="payment_method_id" class="w-full border border-gray-300 rounded-lg px-4 py-3 text-sm">
                <option value="">Aucun</option>
                @foreach($paymentMethods as $paymentMethod)
                    <option value="{{ $paymentMethod->id }}" @selected((string) old('payment_method_id', $revenue->payment_method_id) === (string) $paymentMethod->id)>{{ $paymentMethod->name }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <div>
        <label class="block text-sm font-semibold text-gray-700 mb-2">Notes</label>
        <textarea name="notes" rows="4" class="w-full border border-gray-300 rounded-lg px-4 py-3 text-sm">{{ old('notes', $revenue->notes) }}</textarea>
    </div>

    <div>
        <label class="block text-sm font-semibold text-gray-700 mb-2">Justificatif</label>
        <input type="file" name="attachment" accept=".pdf,.jpg,.jpeg,.png,.webp" class="w-full border border-gray-300 rounded-lg px-4 py-3 text-sm bg-white">
        <p class="mt-2 text-xs text-gray-500">Formats autorises : PDF, JPG, JPEG, PNG, WEBP. Taille max : 5 Mo.</p>
        @error('attachment')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror

        @if($revenue->attachment_path)
            <div class="mt-3 flex flex-wrap items-center gap-4">
                <a href="{{ $revenue->attachmentUrl() }}" target="_blank" class="text-sm font-semibold text-blue-600 hover:text-blue-800">Ouvrir le fichier actuel</a>
                <a href="{{ $revenue->attachmentUrl() }}" download class="text-sm font-semibold text-gray-600 hover:text-gray-800">Telecharger</a>
                <label class="inline-flex items-center gap-2 text-sm text-gray-600">
                    <input type="checkbox" name="remove_attachment" value="1" class="rounded border-gray-300 text-red-600">
                    Supprimer le fichier actuel
                </label>
            </div>
        @endif
    </div>
</div>