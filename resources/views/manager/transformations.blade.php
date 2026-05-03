@extends('layouts.app')

@section('title', 'Transformations')

@section('content')
<div class="max-w-7xl mx-auto p-8">
    <div class="bg-white rounded-3xl shadow-2xl p-8 mb-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-6">Gestion des Transformations</h1>
        <p class="text-lg text-gray-600 mb-8">Ajoutez des avant/après pour inspirer les visiteurs</p>

        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-6 py-3 rounded-2xl mb-6">
                {{ session('success') }}
            </div>
        @endif

        <!-- Upload Form -->
        <div class="bg-gradient-to-r from-blue-50 to-indigo-50 p-8 rounded-3xl mb-12">
            <h2 class="text-2xl font-bold mb-6">Ajouter Transformation</h2>
            <form action="{{ route('manager.transformations.store') }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-2 gap-8">
                @csrf
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Nom du client</label>
                    <input type="text" name="client_name" value="{{ old('client_name') }}" required 
                           class="w-full p-4 border border-gray-300 rounded-2xl focus:ring-2 focus:ring-blue-500">
                    @error('client_name')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Photo AVANT</label>
                    <input type="file" name="image_before" required accept="image/*" 
                           class="w-full p-4 border border-gray-300 rounded-2xl focus:ring-2 focus:ring-blue-500">
                    @error('image_before')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Photo APRÈS</label>
                    <input type="file" name="image_after" required accept="image/*" 
                           class="w-full p-4 border border-gray-300 rounded-2xl focus:ring-2 focus:ring-blue-500">
                    @error('image_after')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Description (optionnel)</label>
                    <textarea name="description" rows="4" class="w-full p-4 border border-gray-300 rounded-2xl focus:ring-2 focus:ring-blue-500">{{ old('description') }}</textarea>
                    @error('description')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="md:col-span-2">
                    <button type="submit" class="w-full bg-gradient-to-r from-emerald-500 to-green-600 hover:from-emerald-600 hover:to-green-700 text-white font-bold py-4 px-8 rounded-2xl shadow-xl hover:shadow-2xl transition-all">
                        💪 Ajouter Transformation
                    </button>
                </div>
            </form>
        </div>

        <!-- Transformations List -->
        <h2 class="text-2xl font-bold mb-8">Transformations Publiées ({{ $transformations->count() }})</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($transformations as $transformation)
                <div class="bg-white rounded-3xl shadow-lg overflow-hidden hover:shadow-2xl transition-all group">
                    <!-- Slider Container -->
                    <div class="relative h-64 overflow-hidden">
                        <!-- Before Image -->
                        <img src="{{ asset('storage/' . $transformation->image_before) }}" 
                             alt="Avant" class="absolute inset-0 w-full h-full object-cover group-hover:opacity-30 transition-opacity">
                        
                        <!-- After Image Overlay -->
                        <img src="{{ asset('storage/' . $transformation->image_after) }}" 
                             alt="Après" class="absolute inset-0 w-full h-full object-cover opacity-0 group-hover:opacity-100 transition-opacity">
                        
                        <!-- Labels -->
                        <div class="absolute top-4 left-4 right-4 flex space-x-2">
                            <span class="bg-black/80 text-white px-3 py-1 rounded-xl text-sm font-bold opacity-100 group-hover:opacity-0 transition-all">AVANT</span>
                            <span class="bg-emerald-500/90 text-white px-3 py-1 rounded-xl text-sm font-bold opacity-0 group-hover:opacity-100 transition-all">APRÈS</span>
                        </div>
                    </div>

                    <!-- Content -->
                    <div class="p-6">
                        <h3 class="text-xl font-bold text-gray-900 mb-2">{{ $transformation->client_name }}</h3>
                        @if($transformation->description)
                            <p class="text-gray-600 mb-4">{{ $transformation->description }}</p>
                        @endif
                        <div class="text-xs text-gray-500">
                            Ajoutée il y a {{ $transformation->created_at->diffForHumans() }}
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-16">
                    <svg class="mx-auto h-16 w-16 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
                    </svg>
                    <h3 class="text-xl font-bold text-gray-900 mb-2">Aucune transformation</h3>
                    <p class="text-gray-600">Ajoutez la première histoire de succès!</p>
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection

