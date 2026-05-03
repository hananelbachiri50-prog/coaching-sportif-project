<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Toutes les séances - Manager</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; padding: 20px; }
        .container { max-width: 1000px; margin: 0 auto; }
        header { background: white; padding: 20px; border-radius: 10px; margin-bottom: 20px; display: flex; justify-content: space-between; }
        h1 { color: #333; }
        .nav a { margin-left: 20px; color: #555; text-decoration: none; }
        table { width: 100%; background: white; border-radius: 10px; border-collapse: collapse; }
        th, td { padding: 15px; text-align: left; border-bottom: 1px solid #eee; }
        th { background: #f8f9fa; color: #555; }
        .statut { padding: 5px 10px; border-radius: 15px; font-size: 12px; }
        .statut-EnAttente { background: #ffc107; color: #333; }
        .statut-Confirmee { background: #28a745; color: white; }
        .statut-Refusee { background: #dc3545; color: white; }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <h1> Gestion des Séances</h1>
            <nav class="nav">
                <a href="{{ route('manager.pending') }}">En attente</a>
                <a href="{{ route('manager.salles') }}">Salles</a>
                <a href="{{ route('manager.users') }}">Utilisateurs</a>
                <a href="{{ route('logout') }}">Déconnexion</a>
            </nav>
        </header>

        <table>
            <thead>
                <tr>
                    <th>Titre</th>
                    <th>Coach</th>
                    <th>Date</th>
                    <th>Salle</th>
                    <th>Statut</th>
                </tr>
            </thead>
            <tbody>
                @foreach($sessions as $seance)
                <tr>
                    <td>{{ $seance->titre }}</td>
                    <td>{{ $seance->coach->nom }}</td>
                    <td>{{ \Carbon\Carbon::parse($seance->date_heure)->format('d/m/Y H:i') }}</td>
                    <td>{{ $seance->salle->nom }}</td>
                    <td><span class="statut statut-{{ $seance->statut }}">{{ $seance->statut }}</span></td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</body>
</html>
