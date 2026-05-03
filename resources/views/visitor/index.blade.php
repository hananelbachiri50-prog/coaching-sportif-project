@extends('layouts.app')

@section('title', 'Accueil - Coaching Sportif Rabat')

@section('content')
<!-- Hero Section -->
<section class="relative overflow-hidden bg-gradient-to-br from-gray-900 via-purple-900 to-black min-h-screen flex items-center justify-center text-center text-white px-4">
    <video autoplay muted loop class="absolute inset-0 w-full h-full object-cover opacity-50" poster="https://images.unsplash.com/photo-1534438327276-14e0370f3f33?w=1920">
        <source src="https://assets.mixkit.co/videos/preview/mixkit-intense-fitness-session-1517-large.mp4" type="video/mp4">
    </video>
    <div class="absolute inset-0 bg-gradient-to-r from-black/70 via-transparent to-black/70"></div>
    <div class="relative z-20 max-w-4xl mx-auto px-4">
        <h1 class="text-5xl md:text-7xl font-black mb-8 leading-tight animate-fade-in-up">
            Machi Ghi Entraînement,<br>
            <span class="bg-gradient-to-r from-emerald-400 to-blue-400 bg-clip-text text-transparent">Hada Changement Dyalek</span>
        </h1>
        <p class="text-xl md:text-2xl mb-12 max-w-2xl mx-auto opacity-90 leading-relaxed animate-fade-in-up animation-delay-200">
            Rejoignez les coachs certifiés de Rabat pour transformer votre corps et votre vie. Programmes personnalisés, résultats garantis.
        </p>
        <div class="flex flex-col sm:flex-row gap-6 justify-center items-center animate-fade-in-up animation-delay-400">
            <a href="{{ route('activities.index') }}" class="group bg-gradient-to-r from-emerald-500 to-green-600 hover:from-emerald-600 hover:to-green-700 text-white px-12 py-6 rounded-3xl font-bold text-lg shadow-2xl hover:shadow-emerald-500/25 transition-all duration-500 transform hover:-translate-y-2">
                Découvrir Programmes
                <svg class="w-5 h-5 ml-2 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                </svg>
            </a>
            <a href="#transformations" class="border-2 border-white/30 hover:border-white text-white px-12 py-6 rounded-3xl font-bold text-lg transition-all duration-500 hover:bg-white hover:text-gray-900">
                Voir Résultats Réels
            </a>
        </div>
    </div>
</section>

<!-- Services -->
<section class="py-24 bg-gradient-to-b from-black to-gray-900">
    <div class="max-w-7xl mx-auto px-6">
        <div class="text-center mb-24">
            <h2 class="text-4xl md:text-5xl font-black mb-6">Nos Services Premium</h2>
            <p class="text-xl text-gray-400 max-w-2xl mx-auto">Tout ce dont vous avez besoin pour réussir votre transformation physique</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <div class="group text-center transform hover:scale-105 transition-all duration-500">
                <div class="w-24 h-24 bg-gradient-to-r from-blue-500 to-purple-600 rounded-3xl mx-auto mb-6 group-hover:rotate-12 transition-all duration-500 flex items-center justify-center">
                    <svg class="w-12 h-12 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <h3 class="text-2xl font-bold mb-4">Coaching Individuel</h3>
                <p class="text-lg text-gray-400 mb-6">Programmes 100% personnalisés selon vos objectifs, niveau et emploi du temps</p>
            </div>
            <div class="group text-center transform hover:scale-105 transition-all duration-500">
                <div class="w-24 h-24 bg-gradient-to-r from-green-500 to-emerald-600 rounded-3xl mx-auto mb-6 group-hover:rotate-12 transition-all duration-500 flex items-center justify-center">
                    <svg class="w-12 h-12 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12.5293 18.172l-4.2426-4.2426a2 2 0 00-2.8284 0l-4.2426 4.2426M12.5293 18.172L16.7717 13.93a2 2 0 012.8284 0l4.2426 4.2426M21 15.414l-3.2426-3.2426a2 2 0 00-2.8284 0L12 16.586l-2.8284-2.414a2 2 0 00-2.8284 0L3 15.414"/>
                    </svg>
                </div>
                <h3 class="text-2xl font-bold mb-4">Plans Nutrition</h3>
                <p class="text-lg text-gray-400 mb-6">Suivi nutritionnel complet avec plans repas adaptés à vos objectifs</p>
            </div>
            <div class="group text-center transform hover:scale-105 transition-all duration-500">
                <div class="w-24 h-24 bg-gradient-to-r from-orange-500 to-red-600 rounded-3xl mx-auto mb-6 group-hover:rotate-12 transition-all duration-500 flex items-center justify-center">
                    <svg class="w-12 h-12 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                    </svg>
                </div>
                <h3 class="text-2xl font-bold mb-4">Suivi en Ligne</h3>
                <p class="text-lg text-gray-400 mb-6">Application mobile + suivi 24/7 avec coach personnel</p>
            </div>
        </div>
    </div>
</section>

<!-- Transformations Before/After - Social Proof -->
<section id="transformations" class="py-24 bg-gradient-to-t from-gray-900 to-transparent relative overflow-hidden">
    <div class="max-w-7xl mx-auto px-6">
        <div class="text-center mb-24">
            <h2 class="text-4xl md:text-5xl font-black mb-6">Résultats Réels - Avant / Après</h2>
            <p class="text-xl text-gray-400 max-w-2xl mx-auto">Nos clients ont transformé leur corps avec notre accompagnement</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse(\App\Models\Transformation::latest()->take(6) as $transformation)
                <div class="group relative bg-white/10 backdrop-blur-xl rounded-3xl p-8 shadow-2xl hover:shadow-3xl transition-all duration-500 transform hover:-translate-y-4 border border-white/20">
                    <!-- Image Slider Effect -->
                    <div class="relative h-80 rounded-2xl overflow-hidden mb-6">
                        <img src="{{ asset('storage/' . $transformation->image_before) }}" 
                             alt="Avant" class="absolute inset-0 w-full h-full object-cover opacity-100 group-hover:opacity-0 transition-all duration-700">
                        <img src="{{ asset('storage/' . $transformation->image_after) }}" 
                             alt="Après" class="absolute inset-0 w-full h-full object-cover opacity-0 group-hover:opacity-100 transition-all duration-700">
                        
                        <!-- Overlay Labels -->
                        <div class="absolute top-6 left-6 right-6 flex justify-between">
                            <span class="bg-black/80 text-white px-4 py-2 rounded-2xl font-bold opacity-100 group-hover:opacity-0 transition-all">AVANT</span>
                            <span class="bg-emerald-500 text-white px-4 py-2 rounded-2xl font-bold opacity-0 group-hover:opacity-100 transition-all">APRÈS</span>
                        </div>
                    </div>
                    
                    <div class="text-center">
                        <h3 class="text-2xl font-black text-white mb-4">{{ $transformation->client_name }}</h3>
                        @if($transformation->description)
                            <p class="text-lg text-gray-300 mb-6">{{ $transformation->description }}</p>
                        @endif
                        <div class="text-sm text-gray-400">
                            {{ $transformation->created_at->format('M Y') }}
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-24">
                    <svg class="mx-auto h-24 w-24 text-gray-500 mb-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    <h3 class="text-3xl font-black text-white mb-4">Bientôt nos premières transformations</h3>
                    <p class="text-xl text-gray-400">Les résultats de nos clients seront affichés ici</p>
                </div>
            @endforelse
        </div>
        <div class="text-center mt-16">
            <a href="{{ route('manager.transformations') }}" class="inline-flex items-center bg-gradient-to-r from-emerald-500 to-green-600 hover:from-emerald-600 hover:to-green-700 text-white px-12 py-6 rounded-3xl font-bold text-lg shadow-2xl hover:shadow-emerald-500/25 transition-all duration-500">
                ➕ Ajouter Transformation (Admin)
                <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                </svg>
            </a>
        </div>
    </div>
</section>

<!-- Testimonials -->
<section class="py-24 bg-black/50">
    <div class="max-w-4xl mx-auto px-6">
        <div class="text-center mb-20">
            <h2 class="text-4xl md:text-5xl font-black mb-6">Ce que disent nos clients</h2>
            <p class="text-xl text-gray-400">Résultats et témoignages authentiques</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <div class="bg-white/10 backdrop-blur-xl rounded-3xl p-10 text-center border border-white/20">
                <div class="w-20 h-20 bg-gradient-to-br from-emerald-400 to-blue-500 rounded-3xl mx-auto mb-6 flex items-center justify-center">
                    <span class="text-2xl font-bold">MA</span>
                </div>
                <p class="text-lg mb-6 italic">"Perdu 12kg en 3 mois! Les coachs sont incroyables"</p>
                <div class="font-bold text-emerald-400">- Fatima A.</div>
            </div>
            <div class="bg-white/10 backdrop-blur-xl rounded-3xl p-10 text-center border border-white/20">
                <div class="w-20 h-20 bg-gradient-to-br from-purple-400 to-pink-500 rounded-3xl mx-auto mb-6 flex items-center justify-center">
                    <span class="text-2xl font-bold">AB</span>
                </div>
                <p class="text-lg mb-6 italic">"Gagné 8kg de muscle pur. Programme parfait!"</p>
                <div class="font-bold text-emerald-400">- Ahmed B.</div>
            </div>
            <div class="bg-white/10 backdrop-blur-xl rounded-3xl p-10 text-center border border-white/20">
                <div class="w-20 h-20 bg-gradient-to-br from-orange-400 to-red-500 rounded-3xl mx-auto mb-6 flex items-center justify-center">
                    <span class="text-2xl font-bold">LH</span>
                </div>
                <p class="text-lg mb-6 italic">"Première fois que je tiens mes objectifs fitness"</p>
                <div class="font-bold text-emerald-400">- Laila H.</div>
            </div>
        </div>
    </div>
</section>

<!-- Coaches Section -->
<section class="py-24 bg-gradient-to-b from-gray-900/50 to-black">
    <div class="max-w-7xl mx-auto px-6">
        <div class="text-center mb-20">
            <h2 class="text-4xl md:text-5xl font-black mb-6">Nos Coachs d'Élite</h2>
            <p class="text-xl text-gray-400 max-w-2xl mx-auto">Certifiés et passionnés par votre succès</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach(App\Models\User::where('role', 'coach')->take(3) as $coach)
                <div class="group bg-white/10 backdrop-blur-xl rounded-3xl overflow-hidden shadow-2xl hover:shadow-emerald-500/25 border border-white/20 hover:border-emerald-400/50 transition-all duration-500 transform hover:-translate-y-4">
                    <div class="h-72 overflow-hidden relative">
                        <img src="https://images.unsplash.com/photo-1560250097-0b93528c311a?w=800" alt="{{ $coach->nom }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-transparent"></div>
                    </div>
                    <div class="p-8">
                        <h3 class="text-2xl font-black mb-2">{{ $coach->nom }}</h3>
                        <p class="text-emerald-400 font-semibold mb-4">Coach Certifié</p>
                        <p class="text-gray-300 mb-6">{{ $coach->coach?->specialty ?? 'Multi-spécialités' }}</p>
                        <a href="{{ route('visitor.coach', $coach) }}" class="inline-flex items-center text-emerald-400 hover:text-emerald-300 font-bold group/link">
                            Voir Profil Coach
                            <svg class="w-4 h-4 ml-1 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                            </svg>
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Pricing -->
<section class="py-24 bg-gradient-to-t from-black to-gray-900/50">
    <div class="max-w-6xl mx-auto px-6">
        <div class="text-center mb-24">
            <h2 class="text-4xl md:text-5xl font-black mb-6">Tarifs Adaptés à Tous les Budgets</h2>
            <p class="text-xl text-gray-400 max-w-2xl mx-auto">Choisissez votre plan et commencez dès aujourd'hui</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="group bg-white/10 backdrop-blur-xl rounded-3xl p-10 shadow-2xl border border-white/20 hover:border-emerald-400/50 transition-all">
                <div class="text-6xl mb-4">🆓</div>
                <h3 class="text-3xl font-black mb-4">Débutant</h3>
                <div class="text-5xl font-black text-emerald-400 mb-6">299<span class="text-3xl font-normal text-gray-400">DH/mois</span></div>
                <ul class="space-y-3 mb-10 text-left">
                    <li class="flex items-center">
                        <svg class="w-6 h-6 text-emerald-400 mr-3" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                        </svg>
                        Accès salle 7j/7
                    </li>
                    <li class="flex items-center">
                        <svg class="w-6 h-6 text-emerald-400 mr-3" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                        </svg>
                        1 coaching/semaine
                    </li>
                    <li class="flex items-center">
                        <svg class="w-6 h-6 text-emerald-400 mr-3" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                        </svg>
                        Programme personnalisé
                    </li>
                </ul>
                <a href="{{ route('register') }}" class="block w-full bg-gradient-to-r from-emerald-500 to-green-600 hover:from-emerald-600 hover:to-green-700 text-white font-bold py-5 rounded-2xl shadow-xl hover:shadow-emerald-500/25 transition-all">
                    Commencer
                </a>
            </div>
            <!-- Repeat for other plans -->
        </div>
    </div>
</section>

<!-- CTA Final -->
<section class="py-24 text-center bg-gradient-to-r from-emerald-500 to-green-600">
    <div class="max-w-4xl mx-auto px-6">
        <h2 class="text-4xl md:text-5xl font-black mb-6">Prêt à changer de vie?</h2>
        <p class="text-2xl mb-12 opacity-90">Votre transformation commence aujourd'hui</p>
        <a href="{{ route('register') }}" class="inline-block bg-black hover:bg-gray-900 text-white px-16 py-8 rounded-3xl font-black text-2xl shadow-2xl hover:shadow-black/50 transition-all duration-500 transform hover:-translate-y-2">
            Je commence MAINTENANT
        </a>
    </div>
</section>
@endsection

@push('styles')
<style>
    @keyframes fade-in-up {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    .animate-fade-in-up {
        animation: fade-in-up 0.8s ease-out;
    }
    .animation-delay-200 { animation-delay: 0.2s; }
    .animation-delay-400 { animation-delay: 0.4s; }
</style>
@endpush

