{{-- Vista del Directori de Professionals --}}
{{-- Llista els professionals amb filtres per centre i estat --}}
@extends('layouts.app')

@section('title', 'Directori de Professionals')
@section('page-title', 'Directori de Professionals')
@section('page-description', 'Gestió del personal i centres assignats')

@section('header-actions')
    {{-- El Responsable Tècnic no pot crear professionals --}}
    @if(!Auth::user()->esTecnic())
        <a href="{{ route('professionals.create') }}" class="flex items-center gap-2 bg-primary hover:bg-orange-600 text-white px-4 py-2 rounded-xl font-bold transition-all shadow-lg shadow-primary/20 active:scale-95 text-sm uppercase tracking-wider">
            <span class="material-symbols-outlined text-xl">person_add</span>
            <span>Nou Professional</span>
        </a>
    @endif
@endsection

@section('content')
    {{-- Filtres i Cerca --}}
    <form action="{{ route('professionals.index') }}" method="GET" class="bg-white p-6 rounded-2xl border border-orange-50 shadow-sm space-y-6">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-6 items-end">
            <div class="md:col-span-3">
                <label for="centre_id" class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2">Centre</label>
                <select id="centre_id" name="centre_id" onchange="this.form.submit()" class="w-full rounded-xl border-orange-100 bg-slate-50 text-sm focus:ring-primary/20 focus:border-primary transition-all py-2.5">
                    <option value="">Tots els centres</option>
                    @foreach(\App\Models\Centre::where('actiu', true)->orderBy('nom')->get() as $centre)
                        <option value="{{ $centre->id }}" {{ request('centre_id') == $centre->id ? 'selected' : '' }}>{{ $centre->nom }}</option>
                    @endforeach
                </select>
            </div>
            <div class="md:col-span-4">
                <label for="estat" class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2">Estat de Vinculació</label>
                <select id="estat" name="estat" onchange="this.form.submit()" class="w-full rounded-xl border-orange-100 bg-slate-50 text-sm focus:ring-primary/20 focus:border-primary transition-all py-2.5">
                    <option value="">Tots els estats</option>
                    <option value="actiu_estructura" {{ request('estat') == 'actiu_estructura' ? 'selected' : '' }}>Actiu / Estructura</option>
                    <option value="suplencia_habitual" {{ request('estat') == 'suplencia_habitual' ? 'selected' : '' }}>Suplència Habitual</option>
                    <option value="baixa" {{ request('estat') == 'baixa' ? 'selected' : '' }}>Baixa</option>
                </select>
            </div>
            <div class="md:col-span-5 relative">
                <label for="search" class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2">Cerca Professional</label>
                <div class="relative">
                    <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-400">search</span>
                    <input type="text" id="search" name="search" value="{{ request('search') }}" placeholder="Cerca per nom, cognom o DNI..." class="w-full pl-10 pr-4 py-2.5 bg-slate-50 border-none rounded-xl focus:ring-2 focus:ring-primary/20 text-sm transition-all focus:bg-white focus:shadow-sm">
                </div>
            </div>
        </div>
        @if(request()->anyFilled(['search', 'centre_id', 'estat']))
            <div class="flex justify-end mt-2">
                <a href="{{ route('professionals.index') }}" class="text-xs font-bold text-primary hover:underline flex items-center gap-1">
                    <span class="material-symbols-outlined text-sm">filter_alt_off</span>
                    Netejar filtres
                </a>
            </div>
        @endif
    </form>

    {{-- Llista de professionals --}}
    <section class="bg-white rounded-2xl border border-orange-50 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/50 border-b border-orange-50">
                        <th class="px-6 py-4 text-[10px] font-bold text-slate-400 uppercase tracking-widest">Professional</th>
                        <th class="px-6 py-4 text-[10px] font-bold text-slate-400 uppercase tracking-widest">Centre Assignat</th>
                        <th class="px-6 py-4 text-[10px] font-bold text-slate-400 uppercase tracking-widest">Correu</th>
                        <th class="px-6 py-4 text-[10px] font-bold text-slate-400 uppercase tracking-widest text-center">Estat</th>
                        <th class="px-6 py-4 text-[10px] font-bold text-slate-400 uppercase tracking-widest text-right">Accions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-orange-50">
                    @forelse ($professionals as $pro)
                        <tr class="hover:bg-primary-pastel/10 transition-colors group">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-full bg-slate-100 flex items-center justify-center overflow-hidden border border-orange-100">
                                        <img src="https://ui-avatars.com/api/?name={{ urlencode($pro->nom . ' ' . $pro->cognom) }}&background=f27121&color=fff" alt="Perfil">
                                    </div>
                                    <div>
                                        <p class="text-sm font-bold text-slate-800">{{ $pro->nom }} {{ $pro->cognom }}</p>
                                        <p class="text-[10px] text-slate-400 font-bold uppercase tracking-tighter">{{ $pro->email }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-slate-500 text-sm">{{ $pro->centre->nom ?? '—' }}</td>
                            <td class="px-6 py-4 text-slate-600 text-sm font-medium">{{ $pro->correu_professional ?? $pro->email }}</td>
                            <td class="px-6 py-4 text-center">
                                @if($pro->estat_vinculacio === 'actiu_estructura')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-green-50 text-green-700 uppercase tracking-wider">Actiu</span>
                                @elseif($pro->estat_vinculacio === 'suplencia_habitual')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-orange-50 text-primary uppercase tracking-wider">Suplència</span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-red-50 text-red-600 uppercase tracking-wider">Baixa</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex justify-end gap-1">
                                    <a href="{{ route('material.create', ['user_id' => $pro->id]) }}" class="p-2 text-slate-400 hover:text-orange-500 transition-all hover:bg-orange-50 rounded-xl" title="Lliurar Material">
                                        <span class="material-symbols-outlined text-lg">checkroom</span>
                                    </a>
                                    <a href="{{ route('professionals.edit', $pro) }}" class="p-2 text-slate-400 hover:text-primary transition-all hover:bg-orange-50 rounded-xl" title="Editar">
                                        <span class="material-symbols-outlined text-lg">edit</span>
                                    </a>
                                    <a href="{{ route('professionals.show', $pro) }}" class="p-2 text-slate-400 hover:text-slate-600 transition-all hover:bg-slate-50 rounded-xl" title="Veure Perfil">
                                        <span class="material-symbols-outlined text-lg">visibility</span>
                                    </a>
                                    <form action="{{ route('professionals.destroy', $pro) }}" method="POST" onsubmit="return confirm('Estàs segur que vols donar de baixa aquest professional?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2 text-slate-400 hover:text-red-500 transition-all hover:bg-red-50 rounded-xl">
                                            <span class="material-symbols-outlined text-lg">block</span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-slate-400">
                                <span class="material-symbols-outlined text-4xl mb-2 block">badge</span>
                                <p class="font-bold">Encara no hi ha professionals registrats</p>
                                <p class="text-xs mt-1">Afegeix el primer professional fent clic a "Nou Professional"</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
