<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Liste des événements</title>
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
        <p>Liste des événements</p>
        <p>Exporté le {{ date('d/m/Y') }}</p>
    </div>
    
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nom</th>
                <th>Description</th>
                <th>Date de début</th>
                <th>Date de fin</th>
                <th>Lieu</th>
                <th>Prix</th>
                <th>Statut</th>
            </tr>
        </thead>
        <tbody>
            @foreach($events as $event)
            <tr>
                <td>{{ $event->id }}</td>
                <td>{{ $event->name }}</td>
                <td>{{ Str::limit($event->description, 50) }}</td>
                <td>{{ $event->start_date->format('d/m/Y H:i') }}</td>
                <td>{{ $event->end_date->format('d/m/Y H:i') }}</td>
                <td>{{ $event->location }}</td>
                <td>{{ $event->price > 0 ? $event->price . ' €' : 'Gratuit' }}</td>
                <td>{{ $event->is_active ? 'Actif' : 'Inactif' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    
    <div class="footer">
        Nombre total d'événements : {{ $events->count() }}
    </div>
</body>
</html>