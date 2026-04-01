<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Rapports</title>
    <style>
        body { font-family: Arial, sans-serif; color: #111827; margin: 24px; }
        h1 { margin: 0 0 8px; font-size: 22px; }
        p { margin: 0 0 16px; color: #6b7280; }
        table { width: 100%; border-collapse: collapse; margin-top: 16px; }
        th, td { border: 1px solid #e5e7eb; padding: 10px; font-size: 12px; text-align: left; }
        th { background: #f8fafc; }
        .right { text-align: right; }
        .meta { margin-bottom: 18px; font-size: 12px; color: #475569; }
        @media print { .no-print { display: none; } body { margin: 0; } }
    </style>
</head>
<body>
    <button class="no-print" onclick="window.print()">Imprimer / Exporter PDF</button>
    <h1>Rapport Gestion Interne</h1>
    <p>{{ $summary['period']['label'] }} | {{ $summary['period']['start']->format('d/m/Y') }} - {{ $summary['period']['end']->format('d/m/Y') }}</p>
    <div class="meta">Charges : {{ number_format((float) $summary['totals']['period_expenses'], 2, ',', ' ') }} MAD | Revenus : {{ number_format((float) $summary['totals']['period_revenues'], 2, ',', ' ') }} MAD | Net : {{ number_format((float) $summary['totals']['period_net'], 2, ',', ' ') }} MAD | Operations : {{ $summary['totals']['period_operations'] }}</div>
    <table>
        <thead>
            <tr><th>Categorie</th><th>Type</th><th class="right">Total</th></tr>
        </thead>
        <tbody>
            @foreach($summary['category_breakdown'] as $row)
                <tr>
                    <td>{{ $row['label'] }}</td>
                    <td>{{ $row['type'] }}</td>
                    <td class="right">{{ number_format((float) $row['total'], 2, ',', ' ') }} MAD</td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <script>window.print();</script>
</body>
</html>