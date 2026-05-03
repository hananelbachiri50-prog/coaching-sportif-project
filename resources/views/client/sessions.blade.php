@extends('layouts.app')

@section('title', 'Séances disponibles')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-indigo-50 via-white to-purple-50 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto">
        <!-- Header -->
        <div class="text-center mb-12">
            <h1 class="text-4xl md:text-5xl font-bold bg-gradient-to-r from-gray-900 to-gray-700 bg-clip-text text-transparent mb-4">
                Séances Disponibles
            </h1>
            <p class="text-xl text-gray-600 max-w-2xl mx-auto">Réservez votre séance collective préférée. Places limitées!</p>
        </div>

        <!-- Sessions Grid -->
        @if($sessions->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 mb-12">
                @foreach($sessions as $session)
                    @php
                        $maxPlaces = $session->capacite ?? $session->salle->capacite ?? 20;
                        $placesRestantes = $maxPlaces - $session->participants->count();
                        $isFull = $placesRestantes <= 0;
                        $isRegistered = $session->participants->contains(Auth::id());
                        $progress = max(0, min(100, (($maxPlaces - $placesRestantes) / $maxPlaces) * 100));
                    @endphp
                    
                    <div class="group bg-white rounded-3xl shadow-2xl hover:shadow-3xl transition-all duration-500 transform hover:-translate-y-2 overflow-hidden border border-gray-100">
                        <!-- Image -->
                        <div class="relative h-64 overflow-hidden bg-gradient-to-br from-gray-100 to-gray-200">
                            @if($session->salle->image_url ?? $session->salle->image)
                                <img src="{{ $session->salle->image_url ?? asset($session->salle->image) }}" 
                                     alt="{{ $session->titre }}" 
                                     class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                            @else
                                <div class="w-full h-full flex items-center justify-center">
                                    <svg class="w-24 h-24 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                </div>
                            @endif
                            
                            <!-- Status Badge -->
                            <div class="absolute top-4 right-4">
                                <span class="px-3 py-1 rounded-full text-xs font-bold bg-white/90 backdrop-blur-sm shadow-lg">
                                    {{ $session->statut == 'Confirmee' ? '✓ Confirmée' : ucfirst($session->statut) }}
                                </span>
                            </div>

                            <!-- Capacity Progress -->
                            <div class="absolute bottom-4 left-4 right-4 bg-black/60 backdrop-blur-sm rounded-xl p-3">
                                <div class="flex items-center justify-between text-white text-sm mb-1">
                                    <span>{{ $placesRestantes }} / {{ $maxPlaces }} places</span>
                                    <span>{{ $progress }}%</span>
                                </div>
                                <div class="w-full bg-white/20 rounded-full h-2">
                                    <div class="bg-gradient-to-r from-emerald-400 to-blue-500 h-2 rounded-full transition-all duration-700" style="width: {{ $progress }}%"></div>
                                </div>
                            </div>
                        </div>

                        <!-- Content -->
                        <div class="p-8">
                            <!-- Title -->
                            <h3 class="text-2xl font-bold text-gray-900 mb-3 line-clamp-2 group-hover:text-blue-600 transition-colors">{{ $session->titre }}</h3>

                            <!-- Meta Info -->
                            <div class="space-y-2 mb-6">
                                <!-- Coach -->
                                <div class="flex items-center">
                                    <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-purple-600 rounded-2xl flex items-center justify-center mr-3 flex-shrink-0">
                                        <span class="text-white font-bold text-lg">{{ substr($session->coach->nom, 0, 1) }}</span>
                                    </div>
                                    <div>
                                        <p class="font-semibold text-gray-900">{{ $session->coach->nom }}</p>
                                        <p class="text-sm text-gray-500">Coach Expert</p>
                                    </div>
                                </div>

                                <!-- Date/Time -->
                                <div class="flex items-center text-gray-600">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                    {{ $session->date_heure->format('d M Y \\à H:i') }}
                                </div>

                                <!-- Location -->
                                <div class="flex items-center text-gray-600">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                    </svg>
                                    {{ $session->salle->nom }}
                                </div>
                            </div>

                            <!-- Action Button -->
                            <div class="pt-6 border-t border-gray-100">
                                @if($isRegistered)
                                    <div class="flex items-center justify-between">
                                        <span class="text-lg font-bold text-emerald-600 flex items-center">
                                            <svg class="w-6 h-6 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                            </svg>
                                            Réservé !
                                        </span>
                                        <form action="{{ route('client.annuler', $session->id) }}" method="POST" class="inline">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="px-6 py-3 bg-red-500 hover:bg-red-600 text-white font-bold rounded-xl transition-all duration-200">
                                                Annuler
                                            </button>
                                        </form>
                                    </div>
                                @elseif($isFull)
                                    <button disabled class="w-full py-4 px-6 bg-gray-200 text-gray-500 font-bold rounded-2xl cursor-not-allowed shadow-md flex items-center justify-center">
                                        <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m9.728 9.728L5.636 5.636m9.728 9.728L18.364 5.636M5.636 18.364l9.728-9.728"></path>
                                        </svg>
                                        Complet
                                    </button>
                                @else
                                    <form action="{{ route('client.reserver', $session->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="w-full py-4 px-6 bg-gradient-to-r from-emerald-500 to-green-600 hover:from-emerald-600 hover:to-green-700 text-white font-bold rounded-2xl shadow-xl hover:shadow-2xl transform hover:scale-[1.02] transition-all duration-300 flex items-center justify-center">
                                            <svg class="w-6 h-6 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                            </svg>
                                            Réserver ({{ $placesRestantes }} places)
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="flex justify-center mt-16">
                {{ $sessions->links() }}
            </div>
        @else
            <div class="text-center py-20">
                <svg class="mx-auto h-24 w-24 text-gray-400 mb-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
                </svg>
                <h3 class="text-2xl font-bold text-gray-900 mb-4">Aucune séance disponible</h3>
                <p class="text-lg text-gray-600 mb-8">Revenez bientôt pour de nouvelles sessions passionnantes!</p>
                <a href="{{ route('client.chat.index') }}" class="inline-flex items-center px-8 py-4 bg-gradient-to-r from-purple-500 to-pink-500 hover:from-purple-600 hover:to-pink-600 text-white font-bold rounded-2xl shadow-xl hover:shadow-2xl transition-all duration-300">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                    </svg>
                    Contacter un coach
                </a>
            </div>
        @endif
    </div>
</div>

@push('styles')
<style>
    .line-clamp-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
</style>
@endpush
@endsection
