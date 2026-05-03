<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Coaching Sportif - ISTA')</title>
    <meta name="description" content="Plateforme de gestion des séances collectives de sport">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
    
    @stack('styles')
</head>
<body class="bg-gray-50 text-gray-900 antialiased">
    <!-- Navigation -->
    <nav class="bg-white shadow-lg border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <a href="{{ route('home') }}" class="flex items-center space-x-2">
                        <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.486.682 20.942 20.942 0 01-8.47-2.582 1 1 0 00-.38-.075 1 1 0 01-.737-.341 1 1 0 01-.031-1.674l.384-.38a21.16 21.16 0 002.583-8.47 6.002 6.002 0 016.82-3.486l.158.318a6 6 0 01.517 3.86l-.477 2.387a2 2 0 00-.547 1.022 14.958 14.958 0 003.152 3.152z"></path>
                        </svg>
                        <span class="font-bold text-xl text-gray-900">Coaching Sportif</span>
                    </a>
                </div>
                
                <div class="flex items-center space-x-4">
                    @auth
                        <span class="text-sm text-gray-700">
                            Bonjour, {{ Auth::user()->nom }} ({{ ucfirst(Auth::user()->role) }})
                        </span>
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="text-sm font-medium text-red-600 hover:text-red-500">
                                Déconnexion
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="text-sm font-medium text-gray-700 hover:text-gray-900">Connexion</a>
                        <a href="{{ route('register') }}" class="text-sm font-semibold text-blue-600 bg-blue-100 hover:bg-blue-200 px-4 py-2 rounded-lg transition-colors">S'inscrire</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Flash Messages -->
    @if (session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-xl shadow-md mx-4 sm:mx-6 lg:mx-auto max-w-2xl mt-6 mb-8 mx-auto">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-xl shadow-md mx-4 sm:mx-6 lg:mx-auto max-w-2xl mt-6 mb-8 mx-auto">
            {{ session('error') }}
        </div>
    @endif

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white py-12 mt-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <p>&copy; 2024 Coaching Sportif Rabat. Tous droits réservés.</p>
            <p class="text-sm text-gray-400 mt-2">Développé avec ❤️ pour ISTA</p>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
