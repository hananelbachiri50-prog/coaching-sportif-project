@extends('layouts.app')

@section('title', 'Créer une séance - Manager')

@section('content')
<div class="min-h-screen bg-gray-50 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-2xl mx-auto">
        <div class="bg-white shadow-xl rounded-2xl p-8">
            <div class="flex items-center mb-8">
                <svg class="w-12 h-12 text-blue-600 mr-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                </svg>
                <h1 class="text-3xl font-bold text-gray-900">Créer une nouvelle séance</h1>
            </div>

            <form action="{{ route('manager.sessions.store') }}" method="POST">
                @csrf
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <!-- Titre -->
                    <div>
                        <label for="titre" class="block text-sm font-semibold text-gray-700 mb-2">Titre de la séance *</label>
                        <input type="text" id="titre" name="titre" value="{{ old('titre') }}" required
                               class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200 @error('titre') border-red-500 @enderror"
                               placeholder="Cardio Training, Yoga, Crossfit...">
                        @error('titre')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Coach -->
                    <div>
                        <label for="coach_id" class="block text-sm font-semibold text-gray-700 mb-2">Coach *</label>
                        <select id="coach_id" name="coach_id" required class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200 @error('coach_id') border-red-500 @enderror">
                            <option value="">Sélectionner un coach</option>
                            @foreach($coaches as $coach)
                                <option value="{{ $coach->id }}" {{ old('coach_id') == $coach->id ? 'selected' : '' }}>
                                    {{ $coach->nom }}
                                </option>
                            @endforeach
                        </select>
                        @error('coach_id')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <!-- Date/Heure -->
                    <div>
                        <label for="date_heure" class="block text-sm font-semibold text-gray-700 mb-2">Date et heure *</label>
                        <input type="datetime-local" id="date_heure" name="date_heure" value="{{ old('date_heure') }}" required min="{{ now()->addHour()->format('Y-m-d\TH:i') }}"
                               class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200 @error('date_heure') border-red-500 @enderror">
                        @error('date_heure')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Salle -->
                    <div>
                        <label for="salle_id" class="block text-sm font-semibold text-gray-700 mb-2">Salle *</label>
                        <select id="salle_id" name="salle_id" required class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200 @error('salle_id') border-red-500 @enderror">
                            <option value="">Sélectionner une salle</option>
                            @foreach($salles as $salle)
                                <option value="{{ $salle->id }}" {{ old('salle_id') == $salle->id ? 'selected' : '' }}>
                                    {{ $salle->nom }} ({{ $salle->capacite }} places)
                                </option>
                            @endforeach
                        </select>
                        @error('salle_id')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Capacite -->
                <div class="mb-8">
                    <label for="capacite" class="block text-sm font-semibold text-gray-700 mb-2">Capacité (optionnel, utilise salle par défaut)</label>
                    <input type="number" id="capacite" name="capacite" value="{{ old('capacite') }}" min="1"
                           class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200 @error('capacite') border-red-500 @enderror"
                           placeholder="Ex: 15">
                    @error('capacite')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex flex-col sm:flex-row gap-4 justify-end">
                    <a href="{{ route('manager.sessions') }}" class="px-8 py-3 text-gray-700 font-semibold bg-gray-200 hover:bg-gray-300 rounded-xl transition duration-200 text-center">
                        Annuler
                    </a>
                    <button type="submit" class="px-8 py-3 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-bold rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-1 transition-all duration-200 flex-1 sm:flex-none">
                        Créer la séance
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
