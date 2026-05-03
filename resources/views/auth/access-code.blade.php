@extends('layouts.app')

@section('title', 'Accès Code Client')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-blue-50 to-indigo-100 flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full space-y-8 bg-white shadow-2xl rounded-3xl p-10">
        <div>
            <div class="mx-auto h-20 w-20 bg-gradient-to-br from-blue-500 to-purple-600 rounded-2xl flex items-center justify-center mb-6">
                <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                </svg>
            </div>
            <h2 class="mt-6 text-center text-3xl font-bold text-gray-900 mb-2">Votre Code d'Accès</h2>
            <p class="text-center text-gray-600 mb-8">Entrez le code fourni par le manager pour accéder à votre dashboard</p>
        </div>
        
        @if (session('error'))
            <div class="bg-red-50 border border-red-200 rounded-2xl p-4 mb-6">
                <p class="text-red-800 text-sm">{{ session('error') }}</p>
            </div>
        @endif
        
        <form class="mt-8 space-y-6" action="{{ route('access.code') }}" method="POST">
            @csrf
            
            <div>
                <label for="code" class="block text-sm font-semibold text-gray-700 mb-2">Code d'accès (8 caractères)</label>
                <input id="code" name="code" type="text" maxlength="8" required autocomplete="code" 
                       value="{{ old('code') }}"
                       class="w-full px-5 py-4 border border-gray-300 rounded-2xl shadow-sm placeholder-gray-400 focus:ring-3 focus:ring-blue-500 focus:border-blue-500 focus:outline-none transition duration-200 text-lg tracking-widest uppercase @error('code') border-red-500 ring-2 ring-red-200 @enderror"
                       placeholder="XXXXXXXX">
                @error('code')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
            
            <button type="submit" class="group w-full flex justify-center py-4 px-6 border border-transparent rounded-2xl shadow-xl bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 focus:ring-4 focus:ring-blue-300 font-bold text-xl text-white transition-all duration-300 transform hover:scale-[1.02] hover:shadow-2xl active:scale-[0.98]">
                <span class="group-hover:translate-x-1 transition-transform duration-300">Accéder au Dashboard</span>
            </button>
        </form>
        
        <div class="text-center">
            <a href="{{ route('login') }}" class="text-sm text-blue-600 hover:text-blue-700 font-semibold">Connexion Email/Mot de passe →</a>
        </div>
    </div>
</div>
@endsection
