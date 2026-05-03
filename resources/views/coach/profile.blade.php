@extends('layouts.app')

@section('title', 'Mon Profil')

@section('content')
<div class="max-w-2xl mx-auto p-8">
    <div class="bg-white rounded-3xl shadow-2xl p-8 mb-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-6">Mon Profil Coach</h1>
        
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-6 py-3 rounded-2xl mb-6">
                {{ session('success') }}
            </div>
        @endif
        
        <form action="{{ route('coach.profile.update') }}" method="POST" enctype="multipart/form-data">
            @csrf @method('PATCH')
            
            <div class="space-y-6">
                <!-- Photo -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-3">Photo de profil</label>
                    <div class="flex items-center space-x-6">
                        <div class="w-32 h-32 bg-gradient-to-br from-gray-100 to-gray-200 rounded-3xl flex items-center justify-center border-4 border-dashed border-gray-300">
                            @if(Auth::user()->photo)
                                <img src="{{ asset('storage/' . Auth::user()->photo) }}" class="w-full h-full object-cover rounded-2xl">
                            @else
                                <span class="text-3xl font-bold text-gray-400">{{ substr(Auth::user()->nom, 0, 1) }}</span>
                            @endif
                        </div>
                        <input type="file" name="photo" accept="image/*" class="hidden" id="photo-upload">
                        <label for="photo-upload" class="cursor-pointer bg-blue-500 hover:bg-blue-600 text-white px-6 py-3 rounded-xl font-semibold transition-colors">
                            Changer photo
                        </label>
                    </div>
                    @error('photo')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Specialty -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-3">Spécialité principale</label>
                    <select name="specialty" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition">
                        <option value="">Sélectionner</option>
                        <option value="Cardio" {{ old('specialty', Auth::user()->coach->specialty ?? '') == 'Cardio' ? 'selected' : '' }}>Cardio Training</option>
                        <option value="Crossfit" {{ old('specialty', Auth::user()->coach->specialty ?? '') == 'Crossfit' ? 'selected' : '' }}>Cross Training</option>
                        <option value="Yoga" {{ old('specialty', Auth::user()->coach->specialty ?? '') == 'Yoga' ? 'selected' : '' }}>Yoga / Pilates</option>
                        <option value="Boxe" {{ old('specialty', Auth::user()->coach->specialty ?? '') == 'Boxe' ? 'selected' : '' }}>Boxe</option>
                        <option value="Fitness" {{ old('specialty', Auth::user()->coach->specialty ?? '') == 'Fitness' ? 'selected' : '' }}>Fitness Général</option>
                    </select>
                </div>

                <!-- Bio -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-3">Bio professionnelle</label>
                    <textarea name="bio" rows="5" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition resize-vertical">{{ old('bio', Auth::user()->coach->bio ?? '') }}</textarea>
                </div>

                <!-- Certifications -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-3">Certifications (ex: ACE Certified, CrossFit Level 1)</label>
                    <input type="text" name="certifications" value="{{ old('certifications', Auth::user()->coach->certifications ?? '') }}" 
                           class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition">
                </div>

                <!-- Disponibilité -->
                <div class="flex items-center space-x-4">
                    <label class="flex items-center">
                        <input type="checkbox" name="is_available" value="1" {{ old('is_available', Auth::user()->coach->is_available ?? true) ? 'checked' : '' }} class="w-5 h-5 text-blue-600 rounded">
                        <span class="ml-3 text-sm font-semibold text-gray-700">Disponible actuellement</span>
                    </label>
                </div>

                <button type="submit" class="w-full bg-gradient-to-r from-emerald-500 to-green-600 hover:from-emerald-600 hover:to-green-700 text-white font-bold py-4 px-8 rounded-2xl shadow-xl hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1">
                    Sauvegarder Profil
                </button>
            </div>
        </form>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <div class="bg-white p-6 rounded-2xl shadow-lg">
            <h3 class="text-lg font-bold mb-2">Séances cette semaine</h3>
            <p class="text-3xl font-bold text-blue-600">{{ Auth::user()->seanceCollectives()->whereBetween('date_heure', [now()->startOfWeek(), now()->endOfWeek()])->count() }}</p>
        </div>
        <div class="bg-white p-6 rounded-2xl shadow-lg">
            <h3 class="text-lg font-bold mb-2">Clients vus</h3>
            <p class="text-3xl font-bold text-emerald-600">42</p>
        </div>
        <div class="bg-white p-6 rounded-2xl shadow-lg">
            <h3 class="text-lg font-bold mb-2">Note moyenne</h3>
            <p class="text-3xl font-bold text-amber-600">4.9/5</p>
        </div>
    </div>
</div>
@endsection
