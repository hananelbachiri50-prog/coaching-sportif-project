<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $user->nom }} - Coach</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; padding: 20px; }
        .container { max-width: 800px; margin: 0 auto; }
        .card { background: white; padding: 30px; border-radius: 10px; margin-bottom: 20px; }
        h1 { color: #333; margin-bottom: 20px; }
        h2 { color: #555; margin: 20px 0 10px; }
        .back { display: inline-block; margin-bottom: 20px; color: white; text-decoration: none; }
        .session-item { background: #f8f9fa; padding: 15px; margin: 10px 0; border-radius: 5px; border-left: 4px solid #667eea; }
        .session-item .date { font-weight: 600; color: #333; }
    </style>
</head>
<body>
    <div class="container">
        <a href="{{ route('home') }}" class="back">← Retour</a>
        
        <div class="card">
            <h1>{{ $user->nom }}</h1>
            <p>Coach de sport</p>
            
            <h2>Séances à venir</h2>
            @if($upcomingSessions->isEmpty())
                <p>Aucune séance prévue.</p>
            @else
                @foreach($upcomingSessions as $seance)
                    <div class="session-item">
                        <div class="date">{{ \Carbon\Carbon::parse($seance->date_heure)->format('d/m/Y H:i') }}</div>
                        <div>{{ $seance->titre }}</div>
                        <div>Salle: {{ $seance->salle->nom }}</div>
                    </div>
                @endforeach
            @endif
        </div>
    </div>
</body>
</html>
