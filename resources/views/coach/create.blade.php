<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Proposer une séance - Coaching Sportif</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; padding: 20px; }
        .container { max-width: 600px; margin: 0 auto; background: white; border-radius: 10px; padding: 30px; box-shadow: 0 10px 30px rgba(0,0,0,0.2); }
        h1 { color: #333; margin-bottom: 20px; }
        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 5px; color: #555; font-weight: 600; }
        input, select { width: 100%; padding: 12px; border: 2px solid #ddd; border-radius: 5px; font-size: 16px; }
        input:focus, select:focus { outline: none; border-color: #667eea; }
        .btn { padding: 12px 30px; border: none; border-radius: 5px; cursor: pointer; font-size: 16px; font-weight: 600; }
        .btn-primary { background: #667eea; color: white; }
        .btn-primary:hover { background: #5568d3; }
        .back-link { display: inline-block; margin-top: 15px; color: #667eea; text-decoration: none; }
        .back-link:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Proposer une séance collective</h1>
        
        <form action="{{ route('coach.proposer') }}" method="POST">
            @csrf
            
            <div class="form-group">
                <label for="titre">Titre de la séance</label>
                <input type="text" id="titre" name="titre" placeholder="ex: Cours de Fitness" required>
            </div>
            
            <div class="form-group">
                <label for="date_heure">Date et heure</label>
                <input type="datetime-local" id="date_heure" name="date_heure" required>
            </div>
            
            <div class="form-group">
                <label for="salle_id">Salle</label>
                <select id="salle_id" name="salle_id" required>
                    <option value="">Sélectionner une salle</option>
                    @foreach($salles as $salle)
                        <option value="{{ $salle->id }}">{{ $salle->nom }} ({{ $salle->capacite }} personnes)</option>
                    @endforeach
                </select>
            </div>
            
            <button type="submit" class="btn btn-primary">Proposer la séance</button>
        </form>
        
        <a href="{{ route('coach.sessions') }}" class="back-link">← Retour à mes séances</a>
    </div>
</body>
</html>
