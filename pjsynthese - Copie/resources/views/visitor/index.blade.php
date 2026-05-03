<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Coaching Sportif Rabat - Votre Salle de Sport Professionnelle</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #0a0a0a; color: white; }
        
        /* Hero Section */
        .hero { 
            height: 100vh; 
            background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), 
                        url('https://images.unsplash.com/photo-1534438327276-14e0370f3f33?1920x1080&fit=crop');
            background-size: cover;
            background-position: center;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
        }
        .hero-content { max-width: 800px; padding: 20px; }
        .hero h1 { font-size: 60px; font-weight: 800; margin-bottom: 20px; text-transform: uppercase; }
        .hero p { font-size: 24px; margin-bottom: 30px; color: #ccc; }
        .btn-primary { 
            padding: 18px 40px; 
            background: #e63946; 
            color: white; 
            text-decoration: none; 
            border-radius: 5px; 
            font-weight: 700; 
            font-size: 18px;
            text-transform: uppercase;
            display: inline-block;
        }
        .btn-primary:hover { background: #ff4d5a; }
        
        /* Navigation */
        nav { position: fixed; top: 0; width: 100%; padding: 20px 50px; display: flex; justify-content: space-between; align-items: center; z-index: 100; background: rgba(0,0,0,0.8); }
        .logo { font-size: 28px; font-weight: 800; color: #e63946; }
        .nav-links a { color: white; text-decoration: none; margin-left: 30px; font-weight: 600; }
        .nav-links a:hover { color: #e63946; }
        
        /* Sections */
        section { padding: 80px 50px; }
        
        /* About Section */
        .about { background: #1a1a1a; text-align: center; }
        .about h2 { font-size: 42px; margin-bottom: 20px; }
        .about p { font-size: 20px; color: #aaa; max-width: 700px; margin: 0 auto; }
        
        /* Activities Section */
        .activities { background: #0a0a0a; }
        .section-title { font-size: 42px; text-align: center; margin-bottom: 50px; }
        .activities-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px; max-width: 1200px; margin: 0 auto; }
        .activity-card { 
            background: #1a1a1a; 
            border-radius: 10px; 
            overflow: hidden; 
            transition: transform 0.3s;
        }
        .activity-card:hover { transform: translateY(-10px); }
        .activity-card img { width: 100%; height: 250px; object-fit: cover; }
        .activity-info { padding: 25px; }
        .activity-info h3 { font-size: 24px; margin-bottom: 10px; color: #e63946; }
        .activity-info p { color: #aaa; }
        
        /* Pricing Section */
        .pricing { background: #1a1a1a; }
        .pricing-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 30px; max-width: 1000px; margin: 0 auto; }
        .price-card { 
            background: #0a0a0a; 
            padding: 40px; 
            border-radius: 10px; 
            text-align: center;
            border: 2px solid #333;
        }
        .price-card.featured { border-color: #e63946; }
        .price-card h3 { font-size: 28px; margin-bottom: 15px; }
        .price { font-size: 48px; font-weight: 800; color: #e63946; margin-bottom: 20px; }
        .price span { font-size: 18px; color: #666; }
        .price-card ul { list-style: none; text-align: left; margin: 20px 0; }
        .price-card li { padding: 10px 0; color: #aaa; border-bottom: 1px solid #222; }
        .price-card li::before { content: "✓"; color: #e63946; margin-right: 10px; }
        
/* Gallery Section */
        .gallery { background: #0a0a0a; }
        .gallery-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 10px; max-width: 1200px; margin: 0 auto; }
        .gallery-grid img { width: 100%; height: 250px; object-fit: cover; border-radius: 10px; }
        
        /* Contact Section */
        .contact { background: #1a1a1a; text-align: center; }
        .contact-form { max-width: 600px; margin: 0 auto; }
        .contact-form input, .contact-form textarea { width: 100%; padding: 15px; margin-bottom: 15px; background: #0a0a0a; border: 1px solid #333; color: white; border-radius: 5px; }
        .contact-form textarea { height: 150px; }
        .contact-form button { width: 100%; padding: 15px; background: #e63946; color: white; border: none; border-radius: 5px; font-weight: 700; font-size: 18px; cursor: pointer; }
        
        /* Footer */
        footer { background: #0a0a0a; padding: 30px 50px; text-align: center; border-top: 1px solid #222; }
        footer p { color: #666; }
        
        /* Coach Section */
        .coaches { background: #1a1a1a; }
        .coaches-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px; max-width: 1200px; margin: 0 auto; }
        .coach-card { background: #0a0a0a; border-radius: 10px; overflow: hidden; }
        .coach-card img { width: 100%; height: 300px; object-fit: cover; }
        .coach-info { padding: 20px; }
        .coach-info h3 { color: #e63946; margin-bottom: 5px; }
        .coach-info p { color: #aaa; }
    </style>
</head>
<body>
    <nav>
        <div class="logo">🏋️ COACHING SPORTIF RABAT</div>
        <div class="nav-links">
            <a href="#about">À Propos</a>
            <a href="#activities">Activités</a>
            <a href="#pricing">Tarifs</a>
            <a href="#coaches">Coachs</a>
            <a href="#contact">Contact</a>
            <a href="{{ route('login') }}">Connexion</a>
            <a href="{{ route('register') }}" style="color: #e63946;">Inscription</a>
        </div>
    </nav>

    <div class="hero">
        <div class="hero-content">
            <h1>_transformez Votre Corps</h1>
            <p>Rejoignez la meilleure salle de sport à Rabat avec des coachs certifiés et des équipements modernes</p>
            <a href="{{ route('register') }}" class="btn-primary">Commencer Maintenant - Séance Offerte!</a>
        </div>
    </div>

    <section id="about" class="about">
        <h2>Pourquoi Choisir Coaching Sportif Rabat?</h2>
        <p>Nous offrons des programmes personnalisés, des coachs certifiés et une atmosphère motivante pour atteindre vos objectifs fitness. Que vous soyez débutant ou athlete confirmé, nous avons ce qu'il vous faut!</p>
    </section>

<section id="activities" class="activities">
        <h2 class="section-title">Nos Activités</h2>
        <div class="activities-grid">
            <div class="activity-card">
<img src="https://images.unsplash.com/photo-1549719386-74dfcbf7dbed?w=800" alt="Boxe" style="height: 300px; width: 100%; object-fit: cover;">
                <div class="activity-info">
                    <h3>🥊 BOXE</h3>
                    <p>Learn Boxe Française et anglaise avec des coaches champions. Cardio, technique et self-defense!</p>
                </div>
            </div>
            <div class="activity-card">
<img src="https://images.unsplash.com/photo-1524594152303-9fd13543fe6e?w=800" alt="Zumba" style="height: 300px; width: 100%; object-fit: cover;">
                <div class="activity-info">
                    <h3>💃 ZUMBA</h3>
                    <p>Danses latines amusantes pour brûler des calories en s'amusant!</p>
                </div>
            </div>
            <div class="activity-card">
                <img src="https://images.unsplash.com/photo-1508700929628-666bc8bd84ea?400x300&fit=crop" alt="Danse Orientale" style="height: 250px; object-fit: cover; width: 100%;">
                <div class="activity-info">
                    <h3>🩰 DANSE ORIENTALE</h3>
                    <p>Danse du ventre traditionnelle. Grâce, flexibilité et confiance en soi!</p>
                </div>
            </div>
            <div class="activity-card">
                <img src="https://images.unsplash.com/photo-1534258936925-c48947b6ff82?400x300&fit=crop" alt="Cardio" style="height: 250px; object-fit: cover; width: 100%;">
                <div class="activity-info">
                    <h3>🏃 CARDIO TRAINING</h3>
                    <p>Course, rameur, vélo et plus pour améliorer votre endurance!</p>
                </div>
            </div>
            <div class="activity-card">
                <img src="https://images.unsplash.com/photo-1517836357463-d25ddefac1b4?400x300&fit=crop" alt="Crossfit" style="height: 250px; object-fit: cover; width: 100%;">
                <div class="activity-info">
                    <h3>🔥 CROSS TRAINING</h3>
                    <p>Entraînement fonctionnel intense pour force et puissance!</p>
                </div>
            </div>
            <div class="activity-card">
                <img src="https://images.unsplash.com/photo-1545205597-3d9d02c29597?400x300&fit=crop" alt="Yoga" style="height: 250px; object-fit: cover; width: 100%;">
                <div class="activity-info">
                    <h3>🧘 YOGA</h3>
                    <p>Yoga, Pilate et stretching pour les femmes. Espace privé!</p>
                </div>
            </div>
        </div>
        <div style="text-align: center; margin-top: 30px;">
            <a href="#contact" style="color: #e63946; text-decoration: none; font-weight: 600;">>> Voir plus d'activités...</a>
        </div>
    </section>

    <section id="pricing" class="pricing">
        <h2 class="section-title">Nos Tarifs</h2>
        <div class="pricing-grid">
            <div class="price-card">
                <h3>Débutant</h3>
                <div class="price">299 DH<span>/mois</span></div>
                <ul>
                    <li>Accès salle智能化</li>
                    <li>1 Coaching inclus</li>
                    <li>Programme personnalisé</li>
                    <li>Suivi mensuel</li>
                </ul>
                <a href="{{ route('register') }}" class="btn-primary" style="display: block;">S'inscrire</a>
            </div>
            <div class="price-card featured">
                <h3>Sportif</h3>
                <div class="price">499 DH<span>/mois</span></div>
                <ul>
                    <li>Accès illimité</li>
                    <li>4 Coachings inclus</li>
                    <li>Tous les cours collectifs</li>
                    <li>Acces vestiaire/douche</li>
                </ul>
                <a href="{{ route('register') }}" class="btn-primary" style="display: block;">S'inscrire</a>
            </div>
            <div class="price-card">
                <h3>Premium</h3>
                <div class="price">899 DH<span>/mois</span></div>
                <ul>
                    <li>Accès VIP</li>
                    <li>Coaching illimité</li>
                    <li>Nutritionniste</li>
                    <li>Séance privée</li>
                </ul>
                <a href="{{ route('register') }}" class="btn-primary" style="display: block;">S'inscrire</a>
            </div>
        </div>
    </section>

<section id="coaches" class="coaches">
        <h2 class="section-title">Nos Coachs Certifiés</h2>
        <div class="coaches-grid">
@forelse($coaches as $coach)
                <div class="coach-card">
@if($coach->nom === 'Coach Fatima' || str_contains($coach->nom, 'Fatima'))
                        <img src="https://images.unsplash.com/photo-1594381898411-846e7d193883?w=800" alt="{{ $coach->nom }}" style="height: 300px; width: 100%; object-fit: cover;">
                    @else
                        <img src="https://images.unsplash.com/photo-1567013127542-490d757e51fc?400x300&fit=crop" alt="{{ $coach->nom }}" style="height: 300px; object-fit: cover; width: 100%;">
                    @endif
                    <div class="coach-info">
                        <h3>{{ $coach->nom }}</h3>
                        <p>Coach certifié - {{ $coach->seanceCollectives->count() }} séances</p>
                        <a href="{{ route('visitor.coach', $coach->id) }}" style="color: #e63946; display: block; margin-top: 10px;">>> Voir le profil</a>
                    </div>
                </div>
            @empty
                <p style="text-align: center; color: #666;">Bientôt nos coaches!</p>
            @endforelse
        </div>
    </section>

<section id="gallery" class="gallery">
        <h2 class="section-title">Notre Salle</h2>
        <div class="gallery-grid">
<img src="https://images.unsplash.com/photo-1534438327276-14e5300c3a48?w=800" alt="Notre Salle" style="height: 300px; width: 100%; object-fit: cover;">
            <img src="https://images.unsplash.com/photo-1593079831268-3381b0db4a77?300x250&fit=crop" alt="Cardio" style="height: 250px; object-fit: cover; width: 100%;">
            <img src="https://images.unsplash.com/photo-1571902943202-507ec2618e8f?300x250&fit=crop" alt="Cours Collectifs" style="height: 250px; object-fit: cover; width: 100%;">
            <img src="https://images.unsplash.com/photo-1545205597-3d9d02c29597?300x250&fit=crop" alt="Yoga" style="height: 250px; object-fit: cover; width: 100%;">
        </div>
    </section>

    <section id="contact" class="contact">
        <h2 class="section-title">Contact - Envoyez-nous un Message</h2>
        <form class="contact-form">
            <input type="text" placeholder="Votre nom">
            <input type="email" placeholder="Votre email">
            <textarea placeholder="Votre message..."></textarea>
            <button type="submit">Envoyer le Message</button>
        </form>
    </section>

    <section style="background: #0a0a0a; text-align: center; padding: 40px;">
        <a href="#" style="color: #666; text-decoration: none; margin: 0 20px;">Espace Adhérent</a>
        <a href="#" style="color: #666; text-decoration: none; margin: 0 20px;">FAQ</a>
        <a href="#" style="color: #666; text-decoration: none; margin: 0 20px;">Mentions Légales</a>
    </section>

    <footer>
        <p>© 2024 Coaching Sportif Rabat - Tous droits réservés</p>
        <p style="font-size: 14px; margin-top: 10px;">📍 Avenue Mohammed VI, Rabat - 📞 +212 6XX XXX XXX</p>
    </footer>
</body>
</html>
