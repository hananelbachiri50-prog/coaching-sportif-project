@extends('layouts.app')

@section('title', 'Dashboard Manager')

@section('content')
<div class="p-8">
    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Total Clients -->
        <div class="bg-white p-6 rounded-2xl shadow-lg hover:shadow-xl transition-shadow">
            <div class="flex items-center">
                <div class="p-3 bg-blue-100 rounded-xl">
                    <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Total Clients</p>
                    <p class="text-3xl font-bold text-gray-900">{{ $clientsCount ?? \App\Models\User::where('role', 'client')->count() }}</p>
                </div>
            </div>
        </div>

        <!-- Sessions Today -->
        <div class="bg-white p-6 rounded-2xl shadow-lg hover:shadow-xl transition-shadow">
            <div class="flex items-center">
                <div class="p-3 bg-emerald-100 rounded-xl">
                    <svg class="w-8 h-8 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Séances Aujourd'hui</p>
                    <p class="text-3xl font-bold text-gray-900">{{ $sessionsToday ?? \App\Models\SeanceCollective::whereDate('date_heure', today())->where('statut', 'Confirmee')->count() }}</p>
                </div>
            </div>
        </div>

        <!-- Revenue Month -->
        <div class="bg-white p-6 rounded-2xl shadow-lg hover:shadow-xl transition-shadow">
            <div class="flex items-center">
                <div class="p-3 bg-purple-100 rounded-xl">
                    <svg class="w-8 h-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08 .402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Revenus Mois</p>
                    <p class="text-3xl font-bold text-gray-900">0 DH</p>
                    <p class="text-xs text-green-600 font-semibold mt-1">+12% vs mois passé</p>
                </div>
            </div>
        </div>

        <!-- Pending Sessions -->
        <div class="bg-white p-6 rounded-2xl shadow-lg hover:shadow-xl transition-shadow">
            <div class="flex items-center">
                <div class="p-3 bg-yellow-100 rounded-xl">
                    <svg class="w-8 h-8 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Séances en attente</p>
                    <p class="text-3xl font-bold text-gray-900">{{ $pendingSessions ?? \App\Models\SeanceCollective::where('statut', 'EnAttente')->count() }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-12">
        <div class="lg:col-span-2">
            <!-- Sessions Table -->
            <div class="bg-white rounded-2xl shadow-lg p-6">
                <h2 class="text-2xl font-bold mb-6 flex items-center">
                    <svg class="w-7 h-7 mr-3 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    Dernières séances
                </h2>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="bg-gray-50">
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase">Titre</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase">Coach</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase">Date</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase">Statut</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse($recentSessions ?? [] as $session)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4">{{ $session->titre }}</td>
                                    <td class="px-6 py-4 font-medium">{{ $session->coach->nom ?? 'N/A' }}</td>
                                    <td class="px-6 py-4">{{ $session->date_heure->format('d/m/Y H:i') }}</td>
                                    <td>
                                        <span class="px-3 py-1 rounded-full text-xs font-semibold 
                                            @if($session->statut === 'Confirmee') bg-green-100 text-green-800
                                            @elseif($session->statut === 'EnAttente') bg-yellow-100 text-yellow-800
                                            @else bg-gray-100 text-gray-800 @endif">
                                            {{ ucfirst($session->statut) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex space-x-2">
                                            <a href="{{ route('manager.show', $session) }}" class="text-blue-600 hover:text-blue-900 text-sm font-medium">Voir</a>
                                            <a href="#" class="text-green-600 hover:text-green-900 text-sm font-medium">Editer</a>
                                            <a href="#" class="text-red-600 hover:text-red-900 text-sm font-medium">Supprimer</a>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-12 text-center text-gray-500">
                                        Aucune séance récente
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Quick Actions Sidebar -->
        <div>
            <div class="bg-white rounded-2xl shadow-lg p-6 sticky top-8">
                <h3 class="text-xl font-bold mb-6">Actions Rapides</h3>
                <div class="space-y-4">
                    <a href="{{ route('manager.sessions.create') }}" class="block w-full bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 text-white font-semibold py-4 px-6 rounded-xl text-center transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                        ➕ Nouvelle Séance
                    </a>
                    <a href="{{ route('manager.salles') }}" class="block w-full bg-gradient-to-r from-emerald-500 to-green-600 hover:from-emerald-600 hover:to-green-700 text-white font-semibold py-4 px-6 rounded-xl text-center transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                        🏠 Gérer Salles
                    </a>
                    <a href="{{ route('manager.users') }}" class="block w-full bg-gradient-to-r from-purple-500 to-pink-600 hover:from-purple-600 hover:to-pink-700 text-white font-semibold py-4 px-6 rounded-xl text-center transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                        👥 Gérer Clients
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
