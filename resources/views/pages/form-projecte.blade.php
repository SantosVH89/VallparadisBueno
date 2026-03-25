{{-- Formulari per crear o editar un Projecte --}}
@extends('layouts.app')

@section('title', isset($projecte) ? 'Editar Projecte' : 'Nou Projecte')
@section('page-title', isset($projecte) ? 'Editar Projecte' : 'Nou Projecte')
@section('page-description', isset($projecte) ? 'Modificar les dades del projecte' : 'Donar d\'alta un nou projecte a la plataforma')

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

        <form method="POST" action="{{ isset($projecte) ? route('projectes.update', $projecte->id) : route('projectes.store') }}" class="space-y-6">
            @csrf
            @if(isset($projecte))
                @method('PUT')
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- Nom del projecte --}}
                <div class="md:col-span-2">
                    <label for="nom" class="block text-sm font-semibold text-slate-700 mb-2">Nom del Projecte <span class="text-red-500">*</span></label>
                    <input type="text" id="nom" name="nom" value="{{ old('nom', $projecte->nom ?? '') }}" placeholder="Ex: Innovació Tècnica 2026"
                           class="w-full rounded-xl border border-slate-200 bg-slate-50/50 py-3 px-4 text-slate-900 focus:bg-white focus:border-primary focus:ring-4 focus:ring-primary/5 transition-all outline-none @error('nom') border-red-500 bg-red-50 focus:border-red-500 focus:ring-red-100 @enderror" required>
                </div>

                {{-- Responsable --}}
                <div class="md:col-span-1">
                    <label for="responsable" class="block text-sm font-semibold text-slate-700 mb-2">Responsable <span class="text-red-500">*</span></label>
                    <input type="text" id="responsable" name="responsable" value="{{ old('responsable', $projecte->responsable ?? '') }}" placeholder="Nom del cap de projecte"
                           class="w-full rounded-xl border border-slate-200 bg-slate-50/50 py-3 px-4 text-slate-900 focus:bg-white focus:border-primary focus:ring-4 focus:ring-primary/5 transition-all outline-none" required>
                </div>

                {{-- Data d'Inici --}}
                <div class="md:col-span-1">
                    <label for="data_inici" class="block text-sm font-semibold text-slate-700 mb-2">Data d'inici <span class="text-red-500">*</span></label>
                    <input type="date" id="data_inici" name="data_inici" value="{{ old('data_inici', isset($projecte) ? $projecte->data_inici : date('Y-m-d')) }}"
                           class="w-full rounded-xl border border-slate-200 bg-slate-50/50 py-3 px-4 text-slate-900 focus:bg-white focus:border-primary focus:ring-4 focus:ring-primary/5 transition-all outline-none" required>
                </div>

                {{-- Descripció --}}
                <div class="md:col-span-2">
                    <label for="descripcio" class="block text-sm font-semibold text-slate-700 mb-2">Descripció funcional</label>
                    <textarea id="descripcio" name="descripcio" rows="3" placeholder="Què s'espera assolir amb aquest projecte..."
                              class="w-full rounded-xl border border-slate-200 bg-slate-50/50 py-3 px-4 text-slate-900 focus:bg-white focus:border-primary focus:ring-4 focus:ring-primary/5 transition-all outline-none resize-none">{{ old('descripcio', $projecte->descripcio ?? '') }}</textarea>
                </div>

                {{-- Observacions --}}
                <div class="md:col-span-1">
                    <label for="observacions" class="block text-sm font-semibold text-slate-700 mb-2">Observacions (<span class="font-normal italic">opcional</span>)</label>
                    <textarea id="observacions" name="observacions" rows="2" placeholder="Res a destacar..."
                               class="w-full rounded-xl border border-slate-200 bg-slate-50/50 py-3 px-4 text-slate-900 focus:bg-white focus:border-primary focus:ring-4 focus:ring-primary/5 transition-all outline-none resize-none">{{ old('observacions', $projecte->observacions ?? '') }}</textarea>
                </div>

                {{-- Estat --}}
                <div class="md:col-span-1">
                    <label for="actiu" class="block text-sm font-semibold text-slate-700 mb-2">Estat del Projecte</label>
                    <select id="actiu" name="actiu" class="w-full rounded-xl border border-slate-200 bg-slate-50/50 py-3 px-4 text-slate-900 focus:bg-white focus:border-primary transition-all outline-none">
                        <option value="1" {{ old('actiu', $projecte->actiu ?? 1) == 1 ? 'selected' : '' }}>Actiu</option>
                        <option value="0" {{ old('actiu', $projecte->actiu ?? 1) == 0 ? 'selected' : '' }}>Inactiu</option>
                    </select>
                </div>
            </div>

            {{-- Botons d'acció --}}
            <div class="flex items-center gap-4 pt-6 border-t border-orange-50 mt-8">
                <button type="submit" class="flex items-center gap-2 bg-primary hover:bg-orange-600 text-white px-6 py-3 rounded-xl font-bold transition-all shadow-lg shadow-primary/20 active:scale-95">
                    <span class="material-symbols-outlined text-xl">save_as</span>
                    {{ isset($projecte) ? 'Actualitzar Projecte' : 'Crear Projecte' }}
                </button>
                <a href="{{ route('projectes.index') }}" class="text-slate-500 hover:text-slate-700 font-bold transition-colors">Cancel·lar</a>
            </div>
        </form>
    </div>
@endsection
