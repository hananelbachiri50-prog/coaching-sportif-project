@extends('layouts.app')

@section('title', 'Activities')

@section('content')
<div class="min-h-screen bg-gray-50 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto">
        <!-- Header -->
        <div class="mb-12">
            <h1 class="text-4xl font-bold text-gray-900 mb-4">Our Activities & Training Sessions</h1>
            <p class="text-lg text-gray-600">Discover our diverse range of fitness activities led by expert coaches</p>
        </div>

        <!-- Activities Grid -->
        @if($activities->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 mb-12">
                @foreach($activities as $activity)
                    <div class="bg-white rounded-lg shadow-lg overflow-hidden transition-all duration-300 transform hover:shadow-2xl hover:scale-105">
                        <!-- Image Section -->
                        <div class="relative h-48 overflow-hidden bg-gray-200">
                            @if($activity->salle && $activity->salle->image_url)
                                <img 
                                    src="{{ $activity->salle->image_url }}" 
                                    alt="{{ $activity->titre }}" 
                                    class="w-full h-full object-cover"
                                >
                            @else
                                <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-blue-400 to-purple-500">
                                    <svg class="w-16 h-16 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                </div>
                            @endif
                            
                            <!-- Status Badge -->
                            <div class="absolute top-3 right-3">
                                @if($activity->statut === 'Confirmee')
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                                        ✓ Confirmed
                                    </span>
                                @elseif($activity->statut === 'EnAttente')
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-yellow-100 text-yellow-800">
                                        ⏳ Pending
                                    </span>
                                @elseif($activity->statut === 'Terminee')
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-800">
                                        ✓ Completed
                                    </span>
                                @endif
                            </div>
                        </div>

                        <!-- Content Section -->
                        <div class="p-6">
                            <!-- Activity Title -->
                            <h3 class="text-xl font-bold text-gray-900 mb-2 truncate">{{ $activity->titre }}</h3>

                            <!-- Location -->
                            @if($activity->salle)
                                <p class="text-sm text-gray-500 mb-3 flex items-center">
                                    <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/>
                                    </svg>
                                    <strong>{{ $activity->salle->nom }}</strong>
                                </p>
                            @endif

                            <!-- Date & Time -->
                            <p class="text-sm text-gray-600 mb-3 flex items-center">
                                <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v2h16V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a2 2 0 012-2h8a2 2 0 012 2v8a2 2 0 01-2 2H8a2 2 0 01-2-2V7z" clip-rule="evenodd"/>
                                </svg>
                                {{ $activity->date_heure->format('d/m/Y H:i') }}
                            </p>

                            <!-- Capacity -->
                            <p class="text-sm text-gray-600 mb-4 flex items-center">
                                <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9 6a3 3 0 11-6 0 3 3 0 016 0zM9 6a3 3 0 11-6 0 3 3 0 016 0zM9 6a3 3 0 11-6 0 3 3 0 016 0zM9 6a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                                Places disponibles: <strong>{{ $activity->places_restantes }}</strong> / {{ $activity->capacite ?? $activity->salle?->capacite ?? 0 }}
                            </p>

                            <!-- Coach Tip Section -->
                            @if($activity->coach_tip)
                                <div class="mt-4 p-3 bg-gradient-to-r from-yellow-50 to-orange-50 border border-yellow-200 rounded-lg">
                                    <div class="flex items-start">
                                        <svg class="w-5 h-5 text-yellow-600 mr-2 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M18 5v8a2 2 0 01-2 2h-5l-5 4v-4H4a2 2 0 01-2-2V5a2 2 0 012-2h12a2 2 0 012 2zm-11-1a1 1 0 11-2 0 1 1 0 012 0zM8 9a1 1 0 100-2 1 1 0 000 2zm5 0a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd"/>
                                        </svg>
                                        <div>
                                            <p class="text-sm font-semibold text-yellow-900">Coach Tip:</p>
                                            <p class="text-sm text-yellow-800 mt-1">{{ $activity->coach_tip }}</p>
                                        </div>
                                    </div>
                                </div>
                            @endif

                            <!-- Coach Info Section -->
                            <div class="mt-6 pt-6 border-t border-gray-200">
                                @if($activity->coach)
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center space-x-3">
                                            <!-- Coach Avatar -->
                                            <div class="relative">
                                                @if($activity->coach->photo)
                                                    <img 
                                                        src="{{ asset('storage/' . $activity->coach->photo) }}" 
                                                        alt="{{ $activity->coach->nom }}"
                                                        class="w-12 h-12 rounded-full object-cover border-2 border-blue-500"
                                                    >
                                                @else
                                                    <div class="w-12 h-12 rounded-full bg-gradient-to-br from-blue-400 to-purple-500 flex items-center justify-center border-2 border-blue-500">
                                                        <span class="text-white font-bold text-lg">
                                                            {{ substr($activity->coach->nom, 0, 1) }}
                                                        </span>
                                                    </div>
                                                @endif
                                            </div>
                                            <div>
                                                <p class="text-sm font-semibold text-gray-900">{{ $activity->coach->nom }}</p>
                                                <p class="text-xs text-gray-500">Coach</p>
                                            </div>
                                        </div>
                                        <a href="{{ route('visitor.coach', $activity->coach) }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                                            View →
                                        </a>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="flex justify-center mt-12">
                {{ $activities->links() }}
            </div>
        @else
            <div class="text-center py-12">
                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
                </svg>
                <h3 class="mt-2 text-lg font-medium text-gray-900">No activities available</h3>
                <p class="mt-1 text-gray-500">Check back soon for new training sessions!</p>
            </div>
        @endif
    </div>
</div>

@push('styles')
<style>
    /* Smooth pagination styling */
    .pagination {
        display: flex;
        justify-content: center;
        gap: 0.5rem;
        flex-wrap: wrap;
    }

    .pagination a,
    .pagination span {
        padding: 0.5rem 0.75rem;
        border: 1px solid #e5e7eb;
        border-radius: 0.375rem;
        font-size: 0.875rem;
    }

    .pagination a:hover {
        background-color: #f3f4f6;
    }

    .pagination .active span {
        background-color: #3b82f6;
        color: white;
        border-color: #3b82f6;
    }

    .pagination .disabled span {
        color: #d1d5db;
    }
</style>
@endpush
@endsection
