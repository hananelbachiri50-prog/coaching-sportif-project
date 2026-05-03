<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des salles - Manager</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; padding: 20px; }
        .container { max-width: 900px; margin: 0 auto; }
        .card { background: white; padding: 20px; border-radius: 10px; margin-bottom: 20px; }
        h1 { color: #333; margin-bottom: 10px; }
        h2 { color: #333; margin-top: 20px; margin-bottom: 15px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; color: #555; font-weight: 600; }
        input[type="text"], input[type="number"], textarea { width: 100%; padding: 10px; border: 2px solid #ddd; border-radius: 5px; }
        input[type="file"] { padding: 10px; border: 2px dashed #ddd; border-radius: 5px; width: 100%; }
        .btn { padding: 10px 20px; background: #667eea; color: white; border: none; border-radius: 5px; cursor: pointer; font-weight: 600; }
        .btn:hover { background: #5568d3; }
        .btn-danger { background: #dc3545; }
        .btn-danger:hover { background: #c82333; }
        .btn-sm { padding: 5px 10px; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #eee; }
        .nav { margin-bottom: 20px; }
        .nav a { margin-right: 15px; color: #667eea; text-decoration: none; font-weight: 600; }
        .salle-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 20px; }
        .salle-card { border: 1px solid #eee; border-radius: 10px; padding: 15px; }
        .salle-card img { width: 100%; height: 150px; object-fit: cover; border-radius: 5px; margin-bottom: 10px; }
        .salle-name { font-weight: 700; color: #333; font-size: 18px; }
        .salle-capacite { color: #666; margin-top: 5px; }
        .salle-actions { margin-top: 10px; display: flex; gap: 10px; }
        .form-row { display: flex; gap: 15px; }
        .form-row > div { flex: 1; }
    </style>
</head>
<body>
    <div class="container">
        <div class="card">
            <h1>🏋️ Gestion des Salles</h1>
            <nav class="nav">
                <a href="{{ route('manager.sessions') }}">📋 Séances</a>
                <a href="{{ route('manager.pending') }}">⏳ En attente</a>
                <a href="{{ route('manager.users') }}">👥 Utilisateurs</a>
            </nav>

            <h2>➕ Ajouter une salle</h2>
            <form action="{{ route('manager.salles.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="form-row">
                    <div class="form-group">
                        <label>Nom de la salle</label>
                        <input type="text" name="nom" placeholder="ex: Salle A - Rabat" required>
                    </div>
                    <div class="form-group">
                        <label>Capacité</label>
                        <input type="number" name="capacite" placeholder="ex: 20" required>
                    </div>
                </div>
                <div class="form-group">
                    <label>Photo de la salle</label>
                    <input type="file" name="image" accept="image/*">
                </div>
                <button type="submit" class="btn">➕ Ajouter la salle</button>
            </form>
        </div>

        <div class="card">
            <h2>🏢 Salles existantes ({{ $salles->count() }})</h2>
            
            @if($salles->isEmpty())
                <p style="color: #666;">Aucune salle pour le moment.</p>
            @else
                <div class="salle-grid">
                    @foreach($salles as $salle)
                        <div class="salle-card">
@if($salle->image && file_exists(public_path($salle->image)))
                                <img src="{{ asset($salle->image) }}" alt="{{ $salle->nom }}">
                            @else
                                <img src="https://images.unsplash.com/photo-1534438327276-14e0370f3f33?w=400&h=300&fit=crop" alt="{{ $salle->nom }}">
                            @endif
                            <div class="salle-name">{{ $salle->nom }}</div>
                            <div class="salle-capacite">Capacité: {{ $salle->capacite }} personnes</div>
                            <div class="salle-actions">
                                <form action="{{ route('manager.salles.destroy', $salle->id) }}" method="POST" onsubmit="return confirm('Êtes-vous sûr?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">🗑 Supprimer</button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
        
        <a href="{{ route('home') }}" style="color: white; text-decoration: none;">← Retour à l'accueil</a>
    </div>
</body>
</html>
