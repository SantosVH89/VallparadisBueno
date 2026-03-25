{{-- Formulari per crear o editar un Centre --}}
@extends('layouts.app')

@section('title', isset($centre) ? 'Editar Centre' : 'Nou Centre')
@section('page-title', isset($centre) ? 'Editar Centre' : 'Nou Centre')
@section('page-description', isset($centre) ? 'Modificar les dades del centre' : 'Registrar un nou centre sanitari')

@section('content')
    <div class="bg-white rounded-2xl border border-orange-50 shadow-sm p-8 max-w-3xl">
        {{-- Missatges d'error de validació --}}
        @if ($errors->any())
            <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-xl text-sm text-red-700">
                <p class="font-bold mb-1">Sisplau, corregeix els següents errors:</p>
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Al editar, canvia la direcció i mètode per adreçar-se bé cap al controlador del Laravel --}}
        <form method="POST" action="{{ isset($centre) ? route('centres.update', $centre->id) : route('centres.store') }}" class="space-y-6">
            @csrf
            @if(isset($centre))
                @method('PUT')
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- Nom del centre --}}
                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Nom del Centre</label>
                    <input type="text" name="nom" value="{{ $centre->nom ?? '' }}" placeholder="Ex: Residència Vallparadís"
                           class="w-full rounded-xl border border-slate-200 bg-slate-50/50 py-3 px-4 text-slate-900 focus:bg-white focus:border-primary focus:ring-4 focus:ring-primary/5 transition-all outline-none" required>
                </div>

                {{-- Adreça --}}
                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Adreça</label>
                    <input type="text" name="adreca" value="{{ $centre->adreca ?? '' }}" placeholder="Ex: Carrer de Can Serra, s/n, Terrassa"
                           class="w-full rounded-xl border border-slate-200 bg-slate-50/50 py-3 px-4 text-slate-900 focus:bg-white focus:border-primary focus:ring-4 focus:ring-primary/5 transition-all outline-none">
                </div>

                {{-- Telèfon --}}
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Telèfon</label>
                    <input type="text" name="telefon" value="{{ $centre->telefon ?? '' }}" placeholder="Ex: 937 84 84 00"
                           class="w-full rounded-xl border border-slate-200 bg-slate-50/50 py-3 px-4 text-slate-900 focus:bg-white focus:border-primary focus:ring-4 focus:ring-primary/5 transition-all outline-none">
                </div>

                {{-- Correu --}}
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Correu Electrònic</label>
                    <input type="email" name="correu" value="{{ $centre->correu ?? '' }}" placeholder="Ex: info@centre.cat"
                           class="w-full rounded-xl border border-slate-200 bg-slate-50/50 py-3 px-4 text-slate-900 focus:bg-white focus:border-primary focus:ring-4 focus:ring-primary/5 transition-all outline-none">
                </div>

                {{-- Estat (Només en edició o opcional en creació) --}}
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Estat</label>
                    <select name="actiu" class="w-full rounded-xl border border-slate-200 bg-slate-50/50 py-3 px-4 text-slate-900 focus:bg-white focus:border-primary transition-all outline-none">
                        <option value="1" {{ (old('actiu', $centre->actiu ?? 1) == 1) ? 'selected' : '' }}>Actiu</option>
                        <option value="0" {{ (old('actiu', $centre->actiu ?? 1) == 0) ? 'selected' : '' }}>Inactiu</option>
                    </select>
                </div>
            </div>

            {{-- Botons d'acció --}}
            <div class="flex items-center gap-4 pt-6 border-t border-orange-50">
                <button type="submit" class="flex items-center gap-2 bg-primary hover:bg-orange-600 text-white px-6 py-3 rounded-xl font-bold transition-all shadow-lg shadow-primary/20 active:scale-95">
                    <span class="material-symbols-outlined text-xl">save</span>
                    {{ isset($centre) ? 'Actualitzar Centre' : 'Crear Centre' }}
                </button>
                <a href="{{ route('centres.index') }}" class="text-slate-500 hover:text-slate-700 font-bold transition-colors">Cancel·lar</a>
            </div>
        </form>
    </div>
@endsection
