<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des utilisateurs - Manager</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; padding: 20px; }
        .container { max-width: 900px; margin: 0 auto; }
        .card { background: white; padding: 20px; border-radius: 10px; margin-bottom: 20px; }
        h1 { color: #333; margin-bottom: 20px; }
        h2 { color: #555; margin-bottom: 15px; font-size: 20px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; color: #555; font-weight: 600; }
        input, select { width: 100%; padding: 10px; border: 2px solid #ddd; border-radius: 5px; }
        .btn { padding: 10px 20px; color: white; border: none; border-radius: 5px; cursor: pointer; font-weight: 600; }
        .btn-coach { background: #28a745; }
        .btn-client { background: #17a2b8; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #eee; }
        .role { padding: 5px 10px; border-radius: 15px; font-size: 12px; }
        .role-manager { background: #6f42c1; color: white; }
        .role-coach { background: #28a745; color: white; }
        .role-client { background: #17a2b8; color: white; }
        .nav { margin-bottom: 20px; }
        .nav a { margin-right: 15px; color: #555; text-decoration: none; font-weight: 600; }
        .nav a:hover { color: #667eea; }
    </style>
</head>
<body>
    <div class="container">
        <div class="card">
            <h1>Gestion des Utilisateurs</h1>
            <nav class="nav">
                <a href="{{ route('manager.sessions') }}">Séances</a>
                <a href="{{ route('manager.pending') }}">En attente</a>
                <a href="{{ route('manager.salles') }}">Salles</a>
                <a href="{{ route('manager.users') }}">Utilisateurs</a>
            </nav>

            <h2>Créer un compte coach</h2>
            <form action="{{ route('manager.users.coach') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label>Nom complet</label>
                    <input type="text" name="nom" required>
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" required>
                </div>
                <div class="form-group">
                    <label>Mot de passe</label>
                    <input type="password" name="password" required>
                </div>
                <button type="submit" class="btn btn-coach">Créer le coach</button>
            </form>
        </div>

        <div class="card">
            <h2>Créer un compte client</h2>
            <form action="{{ route('manager.users.client') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label>Nom complet</label>
                    <input type="text" name="nom" required>
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" required>
                </div>
                <div class="form-group">
                    <label>Mot de passe</label>
                    <input type="password" name="password" required>
                </div>
                <button type="submit" class="btn btn-client">Créer le client</button>
            </form>
        </div>

        <div class="card">
            <h2>Tous les utilisateurs</h2>
            <table>
                <thead>
                    <tr>
                        <th>Nom</th>
                        <th>Email</th>
                        <th>Rôle</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $user)
                    <tr>
                        <td>{{ $user->nom }}</td>
                        <td>{{ $user->email }}</td>
                        <td><span class="role role-{{ $user->role }}">{{ $user->role }}</span></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
