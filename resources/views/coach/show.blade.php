<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Détails de la séance</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; padding: 20px; }
        .container { max-width: 700px; margin: 0 auto; background: white; border-radius: 10px; padding: 30px; }
        h1 { color: #333; margin-bottom: 20px; }
        .info { margin-bottom: 15px; }
        .info strong { color: #555; }
        .statut { display: inline-block; padding: 5px 15px; border-radius: 20px; font-size: 14px; font-weight: 600; }
        .statut-EnAttente { background: #ffc107; color: #333; }
        .statut-Confirmee { background: #28a745; color: white; }
        .statut-Refusee { background: #dc3545; color: white; }
        .statut-Annulee { background: #6c757d; color: white; }
        .statut-Terminee { background: #17a2b8; color: white; }
        .back-link { display: inline-block; margin-top: 20px; color: #667eea; text-decoration: none; }
    </style>
</head>
<body>
    <div class="container">
        <h1>{{ $seanceCollective->titre }}</h1>
        
        <div class="info">
            <strong>Date et heure:</strong> {{ \Carbon\Carbon::parse($seanceCollective->date_heure)->format('d/m/Y H:i') }}
        </div>
        
        <div class="info">
            <strong>Salle:</strong> {{ $seanceCollective->salle->nom }}
        </div>
        
        <div class="info">
            <strong>Statut:</strong> 
            <span class="statut statut-{{ $seanceCollective->statut }}">{{ $seanceCollective->statut }}</span>
        </div>
        
        <div class="info">
            <strong>Coach:</strong> {{ $seanceCollective->coach->nom }}
        </div>
        
        <a href="{{ route('coach.sessions') }}" class="back-link">← Retour</a>
    </div>
</body>
</html>
