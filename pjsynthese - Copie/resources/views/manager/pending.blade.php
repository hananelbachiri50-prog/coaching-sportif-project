<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Séances en attente - Manager</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%); min-height: 100vh; padding: 20px; }
        .container { max-width: 900px; margin: 0 auto; background: white; border-radius: 10px; padding: 30px; box-shadow: 0 10px 30px rgba(0,0,0,0.2); }
        h1 { color: #333; margin-bottom: 20px; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .btn { padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; font-size: 14px; font-weight: 600; text-decoration: none; display: inline-block; }
        .btn-validate { background: #28a745; color: white; }
        .btn-reject { background: #dc3545; color: white; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background: #f8f9fa; font-weight: 600; }
        .actions { display: flex; gap: 10px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Séances en attente de validation</h1>
        </div>
        
        @if($pendingSessions->count() > 0)
        <table>
            <thead>
                <tr>
                    <th>Titre</th>
                    <th>Coach</th>
                    <th>Date/Heure</th>
                    <th>Salle</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pendingSessions as $session)
                <tr>
                    <td>{{ $session->titre }}</td>
                    <td>{{ $session->coach->nom }}</td>
                    <td>{{ \Carbon\Carbon::parse($session->date_heure)->format('d/m/Y H:i') }}</td>
                    <td>{{ $session->salle->nom }}</td>
                    <td>
                        <div class="actions">
                            <form action="{{ route('manager.valider', $session->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-validate">Valider</button>
                            </form>
                            <form action="{{ route('manager.rejeter', $session->id) }}". method="POST">
                                @csrf
                                <button type="submit" class="btn btn-reject">Rejeter</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @else
        <p>Aucune séance en attente.</p>
        @endif
    </div>
</body>
</html>
