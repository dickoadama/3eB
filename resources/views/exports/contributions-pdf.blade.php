<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Liste des cotisations</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
        }
        .header h1 {
            margin: 0;
            color: #2c3e50;
        }
        .header p {
            margin: 5px 0;
            color: #7f8c8d;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #bdc3c7;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #ecf0f1;
            font-weight: bold;
        }
        tr:nth-child(even) {
            background-color: #f8f9fa;
        }
        .footer {
            margin-top: 30px;
            text-align: right;
            font-style: italic;
            color: #7f8c8d;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Association 3eB</h1>
        <p>Liste des cotisations</p>
        <p>Exporté le {{ date('d/m/Y') }}</p>
    </div>
    
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Membre</th>
                <th>Montant</th>
                <th>Date de paiement</th>
                <th>Mode de paiement</th>
                <th>Description</th>
                <th>Statut</th>
            </tr>
        </thead>
        <tbody>
            @foreach($contributions as $contribution)
            <tr>
                <td>{{ $contribution->id }}</td>
                <td>{{ $contribution->member->first_name }} {{ $contribution->member->last_name }}</td>
                <td>{{ number_format($contribution->amount, 2, ',', ' ') }} €</td>
                <td>{{ $contribution->payment_date->format('d/m/Y') }}</td>
                <td>{{ $contribution->payment_method }}</td>
                <td>{{ Str::limit($contribution->description, 50) }}</td>
                <td>{{ $contribution->is_paid ? 'Payé' : 'En attente' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    
    <div class="footer">
        Nombre total de cotisations : {{ $contributions->count() }}
    </div>
</body>
</html>