{{-- Vista de Gestió de Centres --}}
{{-- Llista els centres sanitaris i socials amb filtres i paginació --}}
@extends('layouts.app')

@section('title', 'Gestió de Centres')
@section('page-title', 'Gestió de Centres')
@section('page-description', 'Administració de centres sanitaris i socials')

@section('header-actions')
    {{-- El Responsable Tècnic no pot crear nous centres --}}
    @if(!Auth::user()->esTecnic())
        <a href="{{ route('centres.create') }}" class="flex items-center gap-2 bg-primary hover:bg-orange-600 text-white px-4 py-2 rounded-xl font-bold transition-all shadow-lg shadow-primary/20 active:scale-95 text-sm">
            <span class="material-symbols-outlined text-xl">add_circle</span>
            <span>Nou Centre</span>
        </a>
    @endif
@endsection

@section('content')
    {{-- Filtres i Cerca --}}
    <form action="{{ route('centres.index') }}" method="GET" class="bg-white p-4 rounded-2xl border border-orange-50 shadow-sm flex flex-wrap items-center gap-4">
        <div class="relative flex-1 min-w-[300px]">
            <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-400">search</span>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cerca per nom, adreça..." class="w-full pl-10 pr-4 py-2.5 bg-slate-50 border-none rounded-xl focus:ring-2 focus:ring-primary/20 text-sm transition-all focus:bg-white focus:shadow-sm">
        </div>
        <div class="flex gap-2">
            <select name="estat" onchange="this.form.submit()" class="px-4 py-2.5 bg-white border border-orange-100 rounded-xl text-sm font-bold text-slate-600 focus:ring-primary/20 focus:border-primary transition-all">
                <option value="tots" {{ request('estat') == 'tots' ? 'selected' : '' }}>Tots els estats</option>
                <option value="1" {{ request('estat') == '1' || !request()->has('estat') ? 'selected' : '' }}>Només Actius</option>
                <option value="0" {{ request('estat') == '0' ? 'selected' : '' }}>Només Inactius</option>
            </select>
            <button type="submit" class="bg-primary text-white px-4 py-2.5 rounded-xl text-sm font-bold shadow-sm hover:bg-orange-600 transition-all">Filtrar</button>
            @if(request()->has('search') || request()->has('estat'))
                <a href="{{ route('centres.index') }}" class="p-2.5 text-slate-400 hover:text-red-500 rounded-xl transition-all" title="Netejar filtres">
                    <span class="material-symbols-outlined">filter_alt_off</span>
                </a>
            @endif
        </div>
    </form>

    {{-- Taula de centres --}}
    <section class="bg-white rounded-2xl border border-orange-50 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/50 border-b border-orange-50">
                        <th class="px-6 py-4 text-[10px] font-bold text-slate-400 uppercase tracking-widest">Nom del Centre</th>
                        <th class="px-6 py-4 text-[10px] font-bold text-slate-400 uppercase tracking-widest">Adreça</th>
                        <th class="px-6 py-4 text-[10px] font-bold text-slate-400 uppercase tracking-widest">Telèfon</th>
                        <th class="px-6 py-4 text-[10px] font-bold text-slate-400 uppercase tracking-widest">Correu</th>
                        <th class="px-6 py-4 text-[10px] font-bold text-slate-400 uppercase tracking-widest text-center">Estat</th>
                        <th class="px-6 py-4 text-[10px] font-bold text-slate-400 uppercase tracking-widest text-right">Accions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-orange-50">
                    {{-- Iterem sobre els centres que ens passa el controlador --}}
                    @forelse ($centres as $centre)
                        <tr class="hover:bg-primary-pastel/10 transition-colors group">
                            <td class="px-6 py-5 font-bold text-slate-800 text-sm">{{ $centre->nom }}</td>
                            <td class="px-6 py-5 text-slate-500 text-sm">{{ $centre->adreca ?? '—' }}</td>
                            <td class="px-6 py-5 text-slate-600 text-sm font-medium">{{ $centre->telefon ?? '—' }}</td>
                            <td class="px-6 py-5 text-slate-500 text-sm">{{ $centre->correu ?? '—' }}</td>
                            <td class="px-6 py-5 text-center">
                                @if($centre->actiu)
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-green-50 text-green-700 uppercase tracking-wider">Actiu</span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-600 uppercase tracking-wider">Inactiu</span>
                                @endif
                            </td>
                                    <td class="px-6 py-5 text-right">
                                <div class="flex justify-end gap-1">
                                    <a href="{{ route('centres.edit', $centre) }}" class="p-2 text-slate-400 hover:text-primary transition-all hover:bg-orange-50 rounded-xl">
                                        <span class="material-symbols-outlined text-lg">edit</span>
                                    </a>
                                    {{-- Formulari per a la desactivació lògica (destroy) --}}
                                    <form action="{{ route('centres.destroy', $centre) }}" method="POST" onsubmit="return confirm('Estàs segur que vols desactivar aquest centre?')">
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
                        {{-- Missatge quan no hi ha centres --}}
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-slate-400">
                                <span class="material-symbols-outlined text-4xl mb-2 block">apartment</span>
                                <p class="font-bold">Encara no hi ha centres registrats</p>
                                <p class="text-xs mt-1">Crea el primer centre fent clic a "Nou Centre"</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
