<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chat avec {{ $coach->nom }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, sans-serif; background: linear-gradient(135deg, #ee0979, #ff6a00); min-height: 100vh; padding: 20px; }
        .container { max-width: 700px; margin: 0 auto; background: white; border-radius: 10px; overflow: hidden; }
        .header { background: #333; color: white; padding: 20px; display: flex; align-items: center; }
        .header img { width: 40px; height: 40px; border-radius: 50%; }
        .messages { height: 400px; overflow-y: auto; padding: 20px; background: #f8f9fa; }
        .message { max-width: 70%; margin-bottom: 15px; padding: 10px 15px; border-radius: 10px; }
        .message-sent { margin-left: auto; background: #ee0979; color: white; }
        .message-received { background: white; border: 1px solid #ddd; }
        .message-time { font-size: 10px; opacity: 0.7; margin-top: 5px; }
        .form { padding: 20px; display: flex; gap: 10px; }
        .form input { flex: 1; padding: 10px; border: 1px solid #ddd; border-radius: 5px; }
        .form button { padding: 10px 20px; background: #ee0979; color: white; border: none; border-radius: 5px; cursor: pointer; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <img src="{{ $coach->photo ? asset('storage/'.$coach->photo) : asset('images/default-avatar.png') }}" alt="{{ $coach->nom }}">
            <div style="margin-left: 15px;">
                <strong>Chat avec {{ $coach->nom }}</strong>
                <div style="font-size: 12px; opacity: 0.8;">Coach</div>
            </div>
        </div>
        <div class="messages">
            @forelse($messages as $message)
            <div class="message {{ $message->sender_id == Auth::id() ? 'message-sent' : 'message-received' }}">
                <div>{{ $message->contenu }}</div>
                <div class="message-time">{{ $message->created_at->format('d/m H:i') }}</div>
            </div>
            @empty
            <p style="text-align: center; color: #999;">Aucun message. Commencez la conversation!</p>
            @endforelse
        </div>
        <form action="{{ route('client.chat.store') }}" method="POST" class="form">
            @csrf
            <input type="hidden" name="receiver_id" value="{{ $coach->id }}">
            <input type="text" name="contenu" placeholder="Votre message..." required>
            <button type="submit">Envoyer</button>
        </form>
    </div>
</body>
</html>
