<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes Réservations - Coaching Sportif</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; padding: 20px; }
        .container { max-width: 900px; margin: 0 auto; }
        header { background: white; padding: 20px; border-radius: 10px; margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center; }
        h1 { color: #333; }
        .nav a { margin-left: 20px; color: #555; text-decoration: none; }
        .sessions-grid { display: grid; gap: 20px; }
        .session-card { background: white; padding: 20px; border-radius: 10px; }
        .session-card h2 { color: #333; margin-bottom: 10px; }
        .session-card p { color: #666; margin-bottom: 5px; }
        .statut { display: inline-block; padding: 5px 10px; border-radius: 15px; font-size: 12px; font-weight: 600; }
        .statut-Confirmee { background: #28a745; color: white; }
        .statut-Terminee { background: #17a2b8; color: white; }
        .btn { padding: 8px 16px; background: #dc3545; color: white; border: none; border-radius: 5px; cursor: pointer; }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <h1>Mes Réservations</h1>
            <nav class="nav">
                <a href="{{ route('client.sessions') }}">Séances</a>
                <a href="{{ route('logout') }}">Déconnexion</a>
            </nav>
        </header>

        @if($reservations->isEmpty())
            <div class="session-card">
                <p>Aucune réservation.</p>
            </div>
        @else
            <div class="sessions-grid">
                @foreach($reservations as $seance)
                    <div class="session-card">
                        <h2>{{ $seance->titre }}</h2>
                        <p><strong>Date:</strong> {{ \Carbon\Carbon::parse($seance->date_heure)->format('d/m/Y H:i') }}</p>
                        <p><strong>Salle:</strong> {{ $seance->salle->nom }}</p>
                        <p><strong>Coach:</strong> {{ $seance->coach->nom }}</p>
                        <span class="statut statut-{{ $seance->statut }}">{{ $seance->statut }}</span>
                        
                        @if($seance->statut === 'Confirmee')
                            <form action="{{ route('client.annuler', $seance->id) }}" method="POST" style="margin-top: 10px;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn" onclick="return confirm('Annuler cette réservation?')">Annuler</button>
                            </form>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</body>
</html>
