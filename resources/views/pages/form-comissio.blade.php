{{-- Formulari per crear o editar una Comissió --}}
@extends('layouts.app')

@section('title', isset($comissio) ? 'Editar Comissió' : 'Nova Comissió')
@section('page-title', isset($comissio) ? 'Editar Comissió' : 'Nova Comissió')
@section('page-description', isset($comissio) ? 'Modificar dades' : 'Establir un nou grup de treball o comissió')

@section('content')
    <div class="bg-white rounded-2xl border border-orange-50 shadow-sm p-8 max-w-3xl">
        {{-- Errors d'Validació Típics Laravel --}}
        @if ($errors->any())
            <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-xl text-sm text-red-700">
                <p class="font-bold mb-1">Hi ha hagut problemes de validació:</p>
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ isset($comissio) ? route('comissions.update', $comissio->id) : route('comissions.store') }}" class="space-y-6">
            @csrf
            @if(isset($comissio))
                @method('PUT')
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- Nom de la comissio --}}
                <div class="md:col-span-2">
                    <label for="nom" class="block text-sm font-semibold text-slate-700 mb-2">Sector / Nom de la Comissió <span class="text-red-500">*</span></label>
                    <input type="text" id="nom" name="nom" value="{{ old('nom', $comissio->nom ?? '') }}" placeholder="Ex: Comitè de Prevenció de Riscos Laborals"
                           class="w-full rounded-xl border border-slate-200 bg-slate-50/50 py-3 px-4 text-slate-900 focus:bg-white focus:border-primary focus:ring-4 focus:ring-primary/5 transition-all outline-none" required>
                </div>

                {{-- Responsable --}}
                <div class="md:col-span-1">
                    <label for="responsable" class="block text-sm font-semibold text-slate-700 mb-2">Responsable del comitè <span class="text-red-500">*</span></label>
                    <input type="text" id="responsable" name="responsable" value="{{ old('responsable', $comissio->responsable ?? '') }}" placeholder="Tècnic encarregat..."
                           class="w-full rounded-xl border border-slate-200 bg-slate-50/50 py-3 px-4 text-slate-900 focus:bg-white focus:border-primary focus:ring-4 focus:ring-primary/5 transition-all outline-none" required>
                </div>

                {{-- Data d'Inici --}}
                <div class="md:col-span-1">
                    <label for="data_inici" class="block text-sm font-semibold text-slate-700 mb-2">Data de constitució <span class="text-red-500">*</span></label>
                    <input type="date" id="data_inici" name="data_inici" value="{{ old('data_inici', isset($comissio) ? $comissio->data_inici : date('Y-m-d')) }}"
                           class="w-full rounded-xl border border-slate-200 bg-slate-50/50 py-3 px-4 text-slate-900 focus:bg-white focus:border-primary focus:ring-4 focus:ring-primary/5 transition-all outline-none" required>
                </div>

                {{-- Descripció i objectius --}}
                <div class="md:col-span-2">
                    <label for="descripcio" class="block text-sm font-semibold text-slate-700 mb-2">Objectius de la Comissió</label>
                    <textarea id="descripcio" name="descripcio" rows="2" placeholder="Explicació de responsabilitats"
                              class="w-full rounded-xl border border-slate-200 bg-slate-50/50 py-3 px-4 text-slate-900 focus:bg-white focus:border-primary focus:ring-4 focus:ring-primary/5 transition-all outline-none">{{ old('descripcio', $comissio->descripcio ?? '') }}</textarea>
                </div>

                {{-- Observacions  --}}
                <div class="md:col-span-1">
                    <label for="observacions" class="block text-sm font-semibold text-slate-700 mb-2">Anotacions Internes</label>
                    <textarea id="observacions" name="observacions" rows="2" placeholder="Reunions preestablertes..."
                               class="w-full rounded-xl border border-slate-200 bg-slate-50/50 py-3 px-4 text-slate-900 focus:bg-white focus:border-primary transition-all outline-none">{{ old('observacions', $comissio->observacions ?? '') }}</textarea>
                </div>

                {{-- Estat --}}
                <div class="md:col-span-1">
                    <label for="actiu" class="block text-sm font-semibold text-slate-700 mb-2">Estat</label>
                    <select id="actiu" name="actiu" class="w-full rounded-xl border border-slate-200 bg-slate-50/50 py-3 px-4 text-slate-900 focus:bg-white focus:border-primary transition-all outline-none">
                        <option value="1" {{ old('actiu', $comissio->actiu ?? 1) == 1 ? 'selected' : '' }}>Activa</option>
                        <option value="0" {{ old('actiu', $comissio->actiu ?? 1) == 0 ? 'selected' : '' }}>Tancada</option>
                    </select>
                </div>
            </div>

            <div class="flex items-center gap-4 pt-6 border-t border-orange-50 mt-8">
                <button type="submit" class="flex items-center gap-2 bg-primary hover:bg-orange-600 text-white px-6 py-3 rounded-xl font-bold transition-all shadow-lg shadow-primary/20 active:scale-95">
                    <span class="material-symbols-outlined text-xl">groups_3</span>
                    {{ isset($comissio) ? 'Actualitzar Registre' : 'Formar Comissió' }}
                </button>
                {{-- Com Projectes i Comissions comparteixen vista as Index ens recolzem en aquella URL --}}
                <a href="{{ route('projectes.index') }}" class="text-slate-500 hover:text-slate-700 font-bold transition-colors">Tornar enrere</a>
            </div>
        </form>
    </div>
@endsection
