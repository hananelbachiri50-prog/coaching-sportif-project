<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Détails de la séance - Manager</title>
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
        .actions { margin-top: 20px; display: flex; gap: 10px; }
        .btn { padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; font-weight: 600; }
        .btn-valider { background: #28a745; color: white; }
        .btn-rejeter { background: #dc3545; color: white; }
        .btn-annuler { background: #6c757d; color: white; }
        .btn-terminer { background: #17a2b8; color: white; }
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
        
        <div class="info">
            <strong>Participants:</strong> {{ $seanceCollective->participants->count() }}
        </div>
        
        <div class="actions">
            @if($seanceCollective->statut === 'EnAttente')
                <form action="{{ route('manager.valider', $seanceCollective->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-valider">Valider</button>
                </form>
                <form action="{{ route('manager.rejeter', $seanceCollective->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-rejeter">Rejeter</button>
                </form>
            @endif
            
            @if($seanceCollective->statut === 'Confirmee')
                <form action="{{ route('manager.annuler', $seanceCollective->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-annuler">Annuler</button>
                </form>
                <form action="{{ route('manager.terminer', $seanceCollective->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-terminer">Terminer</button>
                </form>
            @endif
        </div>
        
        <a href="{{ route('manager.sessions') }}" class="back-link">← Retour</a>
    </div>
</body>
</html>
