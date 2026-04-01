<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Revenus</title>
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
    <h1>Revenus</h1>
    <p>Liste filtree des revenus exportee depuis Gestion Interne.</p>
    <div class="meta">Total : {{ number_format((float) $revenues->sum('amount'), 2, ',', ' ') }} MAD | Lignes : {{ $revenues->count() }}</div>
    <table>
        <thead>
            <tr><th>Reference</th><th>Titre</th><th>Categorie</th><th>Date</th><th class="right">Montant</th><th>Statut</th></tr>
        </thead>
        <tbody>
            @foreach($revenues as $revenue)
                <tr>
                    <td>{{ $revenue->reference }}</td>
                    <td>{{ $revenue->title }}</td>
                    <td>{{ $revenue->category?->name }}</td>
                    <td>{{ optional($revenue->revenue_date)->format('d/m/Y') }}</td>
                    <td class="right">{{ number_format((float) $revenue->amount, 2, ',', ' ') }} MAD</td>
                    <td>{{ ucfirst($revenue->status) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <script>window.print();</script>
</body>
</html>