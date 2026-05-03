<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes séances - Coaching Sportif</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; padding: 20px; }
        .container { max-width: 800px; margin: 0 auto; background: white; border-radius: 10px; padding: 30px; box-shadow: 0 10px 30px rgba(0,0,0,0.2); }
        h1 { color: #333; margin-bottom: 20px; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .btn { padding: 12px 30px; border: none; border-radius: 5px; cursor: pointer; font-size: 16px; font-weight: 600; text-decoration: none; display: inline-block; }
        .btn-primary { background: #667eea; color: white; }
        .btn-primary:hover { background: #5568d3; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background: #f8f9fa; font-weight: 600; }
        .statut { padding: 5px 10px; border-radius: 3px; font-size: 14px; }
        .EnAttente { background: #ffc107; color: #333; }
        .Confirmee { background: #28a745; color: white; }
        .Refusee { background: #dc3545; color: white; }
        .Annulee { background: #6c757d; color: white; }
        .Terminee { background: #17a2b8; color: white; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Mes séances proposées</h1>
            <a href="{{ route('coach.create') }}" class="btn btn-primary">+ Nouvelle séance</a>
        </div>
        
        @if($sessions->count() > 0)
        <table>
            <thead>
                <tr>
                    <th>Titre</th>
                    <th>Date/Heure</th>
                    <th>Salle</th>
                    <th>Statut</th>
                </tr>
            </thead>
            <tbody>
                @foreach($sessions as $session)
                <tr>
<td>{{ $session->titre }}</td>
                    <td>{{ \Carbon\Carbon::parse($session->date_heure)->format('d/m/Y H:i') }}</td>
                    <td>{{ $session->salle->nom }}</td>
                    <td><span class="statut {{ $session->statut }}">{{ $session->statut }}</span></td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @else
        <p>Aucune séance proposée.</p>
        @endif
    </div>
</body>
</html>
