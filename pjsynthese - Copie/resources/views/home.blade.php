<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Coaching Sportif - ISTA</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; display: flex; justify-content: center; align-items: center; padding: 20px; }
        .container { max-width: 600px; text-align: center; }
        h1 { color: white; font-size: 48px; margin-bottom: 10px; }
        p { color: rgba(255,255,255,0.9); font-size: 20px; margin-bottom: 30px; }
        .btn { padding: 15px 40px; border: none; border-radius: 30px; cursor: pointer; font-size: 18px; font-weight: 600; text-decoration: none; display: inline-block; background: white; color: #667eea; }
        .btn:hover { transform: scale(1.05); }
    </style>
</head>
<body>
    <div class="container">
        <h1>🏋️ Coaching Sportif</h1>
        <p>Plateforme de gestion des séances collectives - ISTA</p>
        <a href="{{ route('login') }}" class="btn">Commencer</a>
    </div>
</body>
</html>
