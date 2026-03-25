{{-- Vista del Perfil del Professional --}}
@extends('layouts.app')

@php
    // Si no s'ha passat un usuari específic (per exemple des del controlador show), 
    // fem servir el propi usuari autenticat
    $userView = $usuari ?? Auth::user();
@endphp

@section('title', 'Perfil de ' . $userView->nom)
@section('page-title', $userView->id === Auth::user()->id ? 'El Meu Perfil' : 'Perfil del Professional')
@section('page-description', 'Informació detallada del professional i contacte')

@section('content')
    {{-- Botó per tornar enrere si estem mirant el perfil d'un altre --}}
    @if($userView->id !== Auth::user()->id)
    <div class="mb-6">
        <a href="{{ route('professionals.index') }}" class="inline-flex items-center gap-2 text-slate-500 hover:text-primary font-bold transition-all">
            <span class="material-symbols-outlined">arrow_back</span>
            Tornar al directori
        </a>
    </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        {{-- Targeta de perfil --}}
        <div class="bg-white rounded-2xl border border-orange-50 shadow-sm p-8 text-center">
            <div class="w-24 h-24 rounded-full bg-primary/20 flex items-center justify-center text-primary font-bold border-4 border-white shadow-lg mx-auto mb-6 overflow-hidden">
                <img src="https://ui-avatars.com/api/?name={{ urlencode($userView->nom . ' ' . $userView->cognom) }}&background=f27121&color=fff&size=96" alt="Perfil" class="w-full h-full">
            </div>
            <h3 class="text-xl font-bold font-display text-slate-900">{{ $userView->nom }} {{ $userView->cognom }}</h3>
            <p class="text-sm text-primary font-bold mt-1">{{ $userView->rol->nom ?? 'Usuari' }}</p>
            <p class="text-xs text-slate-400 mt-2">{{ $userView->email }}</p>

            <div class="mt-6 pt-6 border-t border-orange-50 space-y-3 text-left">
                <div class="flex items-center gap-3 text-sm">
                    <span class="material-symbols-outlined text-slate-400">apartment</span>
                    <span class="text-slate-600">{{ $userView->centre->nom ?? '—' }}</span>
                </div>
                <div class="flex items-center gap-3 text-sm">
                    <span class="material-symbols-outlined text-slate-400">phone</span>
                    <span class="text-slate-600">{{ $userView->telefon ?? '—' }}</span>
                </div>
                <div class="flex items-center gap-3 text-sm">
                    <span class="material-symbols-outlined text-slate-400">location_on</span>
                    <span class="text-slate-600">{{ $userView->adreca ?? '—' }}</span>
                </div>
            </div>
        </div>

        {{-- Detalls del compte --}}
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-2xl border border-orange-50 shadow-sm p-6">
                <h3 class="text-lg font-bold font-display mb-4">Informació del Professional</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Nom</p>
                        <p class="text-sm font-bold text-slate-800">{{ $userView->nom }}</p>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Cognom</p>
                        <p class="text-sm font-bold text-slate-800">{{ $userView->cognom }}</p>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Correu Electrònic</p>
                        <p class="text-sm font-bold text-slate-800">{{ $userView->email }}</p>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Correu Professional</p>
                        <p class="text-sm font-bold text-slate-800">{{ $userView->correu_professional ?? '—' }}</p>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Estat de Vinculació</p>
                        <p class="text-sm font-bold text-slate-800">{{ ucfirst(str_replace('_', ' ', $userView->estat_vinculacio)) }}</p>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Relació</p>
                        <p class="text-sm font-bold text-slate-800">{{ $userView->rol->nom ?? '—' }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
