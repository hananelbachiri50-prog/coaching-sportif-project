<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Séances disponibles - Client</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: linear-gradient(135deg, #ee0979 0%, #ff6a00 100%); min-height: 100vh; padding: 20px; }
        .container { max-width: 1000px; margin: 0 auto; background: white; border-radius: 10px; padding: 30px; box-shadow: 0 10px 30px rgba(0,0,0,0.2); }
        h1 { color: #333; margin-bottom: 20px; }
        .btn { padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; font-size: 14px; font-weight: 600; }
        .btn-book { background: #ee0979; color: white; }
        .btn-book:hover { background: #d00768; }
        .btn-book:disabled { background: #ccc; cursor: not-allowed; }
        .btn-cancel { background: #dc3545; color: white; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background: #f8f9fa; font-weight: 600; }
        .session-image { width: 80px; height: 60px; object-fit: cover; border-radius: 5px; }
        .status-reserved { background: #28a745; color: white; padding: 5px 10px; border-radius: 3px; }
        .status-full { background: #dc3545; color: white; padding: 5px 10px; border-radius: 3px; }
        .places-badge { font-weight: bold; }
        .places-ok { color: #28a745; }
        .places-low { color: #ffc107; }
        .places-none { color: #dc3545; }
        .chat-link { color: #ee0979; text-decoration: none; font-size: 12px; }
        .chat-link:hover { text-decoration: underline; }
        .no-sessions { text-align: center; padding: 40px; color: #666; }
    </style>
</head>
<body>
    <div class="container">
        <h1>🏋️ Séances Collectives Disponibles</h1>
        
        @if($sessions->count() > 0)
        <table>
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Titre</th>
                    <th>Coach</th>
                    <th>Date/Heure</th>
                    <th>Salle</th>
                    <th>Places</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($sessions as $session)
                <?php 
                    $maxPlaces = $session->capacite ?? $session->salle->capacite;
                    $inscrits = $session->participants()->count();
                    $placesRestantes = max(0, $maxPlaces - $inscrits);
                    $estComplet = $placesRestantes <= 0;
                    $dejaInscrit = $session->participants()->contains(Auth::id());
                    $imagePath = $session->salle->image ?? 'images/salles/default.jpg';
                ?>
                <tr>
                    <td>
                        @if($session->salle->image)
                            <img src="{{ asset('storage/' . $session->salle->image) }}" alt="{{ $session->salle->nom }}" class="session-image">
                        @else
                            <img src="{{ asset('images/salles/default.jpg') }}" alt="{{ $session->salle->nom }}" class="session-image">
                        @endif
                    </td>
                    <td>{{ $session->titre }}</td>
                    <td>{{ $session->coach->nom }}</td>
                    <td>{{ \Carbon\Carbon::parse($session->date_heure)->format('d/m/Y H:i') }}</td>
                    <td>{{ $session->salle->nom }}</td>
                    <td>
                        <span class="places-badge 
                            @if($estComplet) places-none
                            @elseif($placesRestantes <= 2) places-low
                            @else places-ok
                            @endif
                        ">
                            {{ $placesRestantes }} / {{ $maxPlaces }}
                        </span>
                    </td>
                    <td>
                        @if($dejaInscrit)
                            <span class="status-reserved">✅ Réservé</span>
                            <form action="{{ route('client.annuler', $session->id) }}" method="POST" style="display:inline;">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-cancel" style="padding:5px 10px;margin-top:5px;">Annuler</button>
                            </form>
                        @elseif($estComplet)
                            <span class="status-full">❌ Complet</span>
                        @else
                            <form action="{{ route('client.reserver', $session->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-book">Réserver</button>
                            </form>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @else
        <div class="no-sessions">
            <h2>🤷 Aucun séance disponible</h2>
            <p>Aucune séance collective confirmée n'est disponible pour le moment.</p>
            <p>Revenez bientôt ou contactez un coach via le chat!</p>
        </div>
        @endif
        
        <div style="margin-top: 30px; padding: 20px; background: #f8f9fa; border-radius: 10px;">
            <h3>💬 Besoin d'aide?</h3>
            <p><a href="{{ route('client.chat.index') }}">Contactez un coach via le chat</a></p>
        </div>
    </div>
</body>
</html>
