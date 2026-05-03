@extends('layouts.app')

@section('title', 'Dashboard Coach')

@section('content')
<div class="p-8">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Left Column - Sessions Agenda -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Header -->
            <div class="bg-white rounded-3xl shadow-lg p-8">
                <h1 class="text-3xl font-bold text-gray-900 mb-4">Bonjour {{ Auth::user()->nom }}!</h1>
                <p class="text-xl text-gray-600">Voici votre planning et tâches du jour.</p>
            </div>

            <!-- Sessions List (Calendar-like) -->
            <div class="bg-white rounded-3xl shadow-lg p-8">
                <h2 class="text-2xl font-bold mb-6 flex items-center">
                    <svg class="w-8 h-8 mr-3 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    Vos prochaines séances
                </h2>
                
                @if($sessions->count() > 0)
                    <div class="space-y-4">
                        @foreach($sessions as $session)
                            <div class="bg-gradient-to-r from-indigo-50 to-blue-50 border border-indigo-200 rounded-2xl p-6 hover:shadow-md transition-all">
                                <div class="flex items-start justify-between mb-3">
                                    <div>
                                        <h3 class="text-xl font-bold text-gray-900">{{ $session->titre }}</h3>
                                        <p class="text-gray-600">{{ $session->salle->nom }}</p>
                                    </div>
                                    <span class="px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-sm font-semibold">
                                        {{ $session->date_heure->format('d/m H:i') }}
                                    </span>
                                </div>
                                <div class="flex items-center justify-between">
                                    <span class="text-sm text-gray-500">Participants: {{ $session->participants->count() }}</span>
                                    <a href="{{ route('coach.attendance', $session) }}" class="bg-emerald-500 hover:bg-emerald-600 text-white px-6 py-2 rounded-xl font-semibold transition-colors">
                                        Marquer Présences
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-12">
                        <svg class="mx-auto h-16 w-16 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <h3 class="text-xl font-bold text-gray-900 mb-2">Aucune séance prévue</h3>
                        <p class="text-gray-600 mb-6">Proposez votre première séance</p>
                        <a href="{{ route('coach.create') }}" class="bg-blue-500 hover:bg-blue-600 text-white px-8 py-3 rounded-xl font-semibold">
                            ➕ Proposer séance
                        </a>
                    </div>
                @endif
            </div>
        </div>

        <!-- Right Column - Profile & Actions -->
        <div class="space-y-6">
            <!-- Profile Card -->
            <div class="bg-white rounded-3xl shadow-lg p-6 sticky top-8">
                <h3 class="text-xl font-bold mb-4">Votre Profil</h3>
                @if($coach)
                    <div class="text-center mb-6">
                        <div class="w-24 h-24 bg-gradient-to-br from-blue-400 to-purple-500 rounded-3xl mx-auto mb-4 flex items-center justify-center">
                            <span class="text-2xl font-bold text-white">{{ substr(Auth::user()->nom, 0, 1) }}</span>
                        </div>
                        <h4 class="text-lg font-bold">{{ Auth::user()->nom }}</h4>
                        <p class="text-blue-600 font-semibold">{{ $coach->specialty ?? 'Spécialité non définie' }}</p>
                        <p class="text-sm text-gray-600 mt-2">{{ Str::limit($coach->bio ?? '', 80) }}</p>
                    </div>
                    <a href="{{ route('coach.profile') }}" class="w-full bg-gradient-to-r from-indigo-500 to-blue-600 text-white py-3 px-6 rounded-2xl font-semibold hover:shadow-xl transition-all">
                        ✏️ Modifier Profil
                    </a>
                @else
                    <p class="text-gray-600 mb-4">Profil coach non configuré</p>
                    <a href="{{ route('coach.profile.edit') }}" class="w-full bg-gradient-to-r from-emerald-500 to-green-600 text-white py-3 px-6 rounded-2xl font-semibold">
                        Configurer Profil
                    </a>
                @endif
            </div>

            <!-- Quick Actions -->
            <div class="bg-white rounded-3xl shadow-lg p-6">
                <h3 class="text-xl font-bold mb-6">Actions Rapides</h3>
                <div class="space-y-3">
                    <a href="{{ route('coach.create') }}" class="block w-full bg-gradient-to-r from-green-500 to-emerald-600 text-white font-semibold py-3 px-4 rounded-xl text-center hover:shadow-lg transition-all">
                        ➕ Nouvelle Séance
                    </a>
                    <a href="{{ route('coach.tips') }}" class="block w-full bg-gradient-to-r from-purple-500 to-pink-600 text-white font-semibold py-3 px-4 rounded-xl text-center hover:shadow-lg transition-all">
                        💡 Conseil du Jour
                    </a>
                </div>
            </div>

            <!-- Recent Tips -->
            <div class="bg-white rounded-3xl shadow-lg p-6">
                <h3 class="text-xl font-bold mb-4">Vos derniers conseils</h3>
                @if($tips->count() > 0)
                    @foreach($tips->take(3) as $tip)
                        <div class="bg-indigo-50 p-4 rounded-xl mb-3">
                            <p class="text-gray-800">{{ Str::limit($tip->tip, 100) }}</p>
                            <p class="text-xs text-gray-500 mt-2">{{ $tip->date->format('d/m/Y') }} • {{ $tip->active ? 'Actif' : 'Archivé' }}</p>
                        </div>
                    @endforeach
                @else
                    <p class="text-gray-600 text-center py-8">Publiez votre premier conseil</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
