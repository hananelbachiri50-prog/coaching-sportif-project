<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - Coaching Sportif</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; display: flex; justify-content: center; align-items: center; padding: 20px; }
        .container { max-width: 400px; width: 100%; background: white; border-radius: 10px; padding: 30px; box-shadow: 0 10px 30px rgba(0,0,0,0.2); }
        h1 { color: #333; margin-bottom: 20px; text-align: center; }
        p { color: #666; margin-bottom: 20px; text-align: center; font-size: 14px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; color: #555; font-weight: 600; }
        input { width: 100%; padding: 12px; border: 2px solid #ddd; border-radius: 5px; font-size: 16px; }
        input:focus { outline: none; border-color: #667eea; }
        .btn { width: 100%; padding: 12px; border: none; border-radius: 5px; cursor: pointer; font-size: 16px; font-weight: 600; background: #667eea; color: white; }
        .btn:hover { background: #5568d3; }
        .test-accounts { margin-top: 20px; padding: 15px; background: #f8f9fa; border-radius: 5px; }
        .test-accounts h3 { font-size: 14px; margin-bottom: 10px; }
        .test-accounts code { display: block; font-size: 12px; margin-bottom: 5px; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Coaching Sportif</h1>
        <p>Connectez-vous pour continuer</p>
        
        <form action="{{ route('login') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" placeholder="votre@email.com" required>
            </div>
            
            <div class="form-group">
                <label for="password">Mot de passe</label>
                <input type="password" id="password" name="password" placeholder="password" required>
            </div>
            
            <button type="submit" class="btn">Se connecter</button>
        </form>
        
        <div class="test-accounts">
            <h3>Comptes de test:</h3>
            <code>manager@test.com / password</code>
            <code>coach@test.com / password</code>
            <code>client@test.com / password</code>
        </div>
    </div>
</body>
</html>
