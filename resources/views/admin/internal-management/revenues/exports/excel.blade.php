<table>
    <thead>
        <tr>
            <th>Reference</th>
            <th>Titre</th>
            <th>Categorie</th>
            <th>Client</th>
            <th>Mode de paiement</th>
            <th>Montant</th>
            <th>Statut</th>
            <th>Date</th>
            <th>Justificatif</th>
        </tr>
    </thead>
    <tbody>
        @foreach($revenues as $revenue)
            <tr>
                <td>{{ $revenue->reference }}</td>
                <td>{{ $revenue->title }}</td>
                <td>{{ $revenue->category?->name }}</td>
                <td>{{ $revenue->client?->name }}</td>
                <td>{{ $revenue->paymentMethod?->name }}</td>
                <td>{{ number_format((float) $revenue->amount, 2, '.', '') }}</td>
                <td>{{ $revenue->status }}</td>
                <td>{{ optional($revenue->revenue_date)->format('Y-m-d') }}</td>
                <td>{{ $revenue->attachmentUrl() }}</td>
            </tr>
        @endforeach
    </tbody>
</table>