{{-- Formulari per registrar lliurament de material (Uniformitat) --}}
@extends('layouts.app')

@section('title', 'Registrar Lliurament')
@section('page-title', 'Lliurament de Material')
@section('page-description', 'Registrar la renovació o lliurament d\'uniformitat a un professional')

@section('content')
    <div class="bg-white rounded-2xl border border-orange-50 shadow-sm p-8 max-w-2xl">
        {{-- L'acció envia les dades al RenovacioUniformitatController@store --}}
        <form method="POST" action="{{ route('material.store') }}" class="space-y-6">
            @csrf

            {{-- Professional que rep el material --}}
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Professional Receptor</label>
                @if(isset($usuari))
                    <input type="hidden" name="user_id" value="{{ $usuari->id }}">
                    <div class="w-full rounded-xl border border-slate-200 bg-slate-100 py-3 px-4 text-slate-600 font-bold">
                        {{ $usuari->nom }} {{ $usuari->cognom }}
                    </div>
                @else
                    <select name="user_id" class="w-full rounded-xl border border-slate-200 bg-slate-50/50 py-3 px-4 text-slate-900 focus:bg-white focus:border-primary transition-all outline-none" required>
                        <option value="">Selecciona un professional...</option>
                        @foreach($professionals as $p)
                            <option value="{{ $p->id }}">{{ $p->nom }} {{ $p->cognom }}</option>
                        @endforeach
                    </select>
                @endif
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- Data del registre --}}
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Data de Lliurament</label>
                    <input type="date" name="data_renovacio" value="{{ date('Y-m-d') }}"
                           class="w-full rounded-xl border border-slate-200 bg-slate-50/50 py-3 px-4 text-slate-900 focus:bg-white focus:border-primary transition-all outline-none" required>
                </div>

                {{-- Persona que fa la gestió (usuari autenticat) --}}
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Entregat per</label>
                    <div class="w-full rounded-xl border border-slate-100 bg-slate-50/30 py-3 px-4 text-slate-400 text-sm font-medium">
                        {{ Auth::user()->nom }} {{ Auth::user()->cognom }}
                    </div>
                </div>
            </div>

            {{-- Detall del lliurament --}}
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Detall del Material</label>
                <textarea name="material_lliurat" rows="4" placeholder="Ex: 2 samarretes talla M, 1 pantaló talla 40..."
                          class="w-full rounded-xl border border-slate-200 bg-slate-50/50 py-3 px-4 text-slate-900 focus:bg-white focus:border-primary transition-all outline-none" required></textarea>
            </div>

            {{-- Botons de control --}}
            <div class="flex items-center gap-4 pt-6 border-t border-orange-50">
                <button type="submit" class="flex items-center gap-2 bg-primary hover:bg-orange-600 text-white px-6 py-3 rounded-xl font-bold transition-all shadow-lg shadow-primary/20 active:scale-95">
                    <span class="material-symbols-outlined text-xl">check_circle</span>
                    Registrar Lliurament
                </button>
                <a href="{{ route('professionals.index') }}" class="text-slate-500 hover:text-slate-700 font-bold transition-colors">Cancel·lar</a>
            </div>
        </form>
    </div>
@endsection
