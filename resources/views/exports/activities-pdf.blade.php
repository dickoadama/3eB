<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Liste des activités</title>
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
        <p>Liste des activités</p>
        <p>Exporté le {{ date('d/m/Y') }}</p>
    </div>
    
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nom</th>
                <th>Description</th>
                <th>Responsable</th>
                <th>Date de début</th>
                <th>Date de fin</th>
                <th>Statut</th>
            </tr>
        </thead>
        <tbody>
            @foreach($activities as $activity)
            <tr>
                <td>{{ $activity->id }}</td>
                <td>{{ $activity->name }}</td>
                <td>{{ Str::limit($activity->description, 50) }}</td>
                <td>{{ $activity->responsibleMember->first_name }} {{ $activity->responsibleMember->last_name }}</td>
                <td>{{ $activity->start_date->format('d/m/Y') }}</td>
                <td>{{ $activity->end_date ? $activity->end_date->format('d/m/Y') : 'Non définie' }}</td>
                <td>
                    @switch($activity->status)
                        @case('planned')
                            Planifiée
                            @break
                        @case('in_progress')
                            En cours
                            @break
                        @case('completed')
                            Terminée
                            @break
                        @case('cancelled')
                            Annulée
                            @break
                    @endswitch
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    
    <div class="footer">
        Nombre total d'activités : {{ $activities->count() }}
    </div>
</body>
</html>