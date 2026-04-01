<table>
    <thead>
        <tr>
            <th>Reference</th>
            <th>Titre</th>
            <th>Categorie</th>
            <th>Fournisseur</th>
            <th>Mode de paiement</th>
            <th>Montant</th>
            <th>Statut</th>
            <th>Date</th>
            <th>Justificatif</th>
        </tr>
    </thead>
    <tbody>
        @foreach($expenses as $expense)
            <tr>
                <td>{{ $expense->reference }}</td>
                <td>{{ $expense->title }}</td>
                <td>{{ $expense->category?->name }}</td>
                <td>{{ $expense->supplier?->name }}</td>
                <td>{{ $expense->paymentMethod?->name }}</td>
                <td>{{ number_format((float) $expense->amount, 2, '.', '') }}</td>
                <td>{{ $expense->status }}</td>
                <td>{{ optional($expense->expense_date)->format('Y-m-d') }}</td>
                <td>{{ $expense->attachmentUrl() }}</td>
            </tr>
        @endforeach
    </tbody>
</table>