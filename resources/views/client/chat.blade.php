<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chat avec Coach</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, sans-serif; background: linear-gradient(135deg, #ee0979, #ff6a00); min-height: 100vh; padding: 20px; }
        .container { max-width: 800px; margin: 0 auto; background: white; border-radius: 10px; padding: 30px; }
        h1 { color: #333; margin-bottom: 20px; }
        .coach-list { display: grid; gap: 15px; }
        .coach-card { display: flex; align-items: center; padding: 15px; background: #f8f9fa; border-radius: 10px; }
        .coach-avatar { width: 50px; height: 50px; border-radius: 50%; object-fit: cover; }
        .coach-info { flex: 1; margin-left: 15px; }
        .coach-nom { font-weight: bold; font-size: 16px; }
        .btn-chat { padding: 10px 20px; background: #ee0979; color: white; border: none; border-radius: 5px; cursor: pointer; }
    </style>
</head>
<body>
    <div class="container">
        <h1>💬 Chat avec Coachs</h1>
        <div class="coach-list">
            @forelse($coaches as $coach)
            <div class="coach-card">
                <img src="{{ $coach->photo ? asset('storage/'.$coach->photo) : asset('images/default-avatar.png') }}" alt="{{ $coach->nom }}" class="coach-avatar">
                <div class="coach-info">
                    <div class="coach-nom">{{ $coach->nom }}</div>
                    @if($coach->bio) <div style="font-size:12px;color:#666;">{{ $coach->bio }}</div> @endif
                </div>
                <a href="{{ route('client.chat.show', $coach->id) }}"><button class="btn-chat">💬 Chat</button></a>
            </div>
            @empty
            <p>Aucun coach disponible.</p>
            @endforelse
        </div>
    </div>
</body>
</html>
