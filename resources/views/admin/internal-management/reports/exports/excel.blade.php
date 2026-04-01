<table>
    <thead>
        <tr><th>Indicateur</th><th>Valeur</th></tr>
    </thead>
    <tbody>
        <tr><td>Periode</td><td>{{ $summary['period']['label'] }}</td></tr>
        <tr><td>Date debut</td><td>{{ $summary['period']['start']->format('Y-m-d') }}</td></tr>
        <tr><td>Date fin</td><td>{{ $summary['period']['end']->format('Y-m-d') }}</td></tr>
        <tr><td>Total charges</td><td>{{ number_format((float) $summary['totals']['period_expenses'], 2, '.', '') }}</td></tr>
        <tr><td>Total revenus</td><td>{{ number_format((float) $summary['totals']['period_revenues'], 2, '.', '') }}</td></tr>
        <tr><td>Resultat net</td><td>{{ number_format((float) $summary['totals']['period_net'], 2, '.', '') }}</td></tr>
        <tr><td>Operations</td><td>{{ $summary['totals']['period_operations'] }}</td></tr>
    </tbody>
</table>
<br>
<table>
    <thead>
        <tr><th>Categorie</th><th>Type</th><th>Total</th></tr>
    </thead>
    <tbody>
        @foreach($summary['category_breakdown'] as $row)
            <tr>
                <td>{{ $row['label'] }}</td>
                <td>{{ $row['type'] }}</td>
                <td>{{ number_format((float) $row['total'], 2, '.', '') }}</td>
            </tr>
        @endforeach
    </tbody>
</table>