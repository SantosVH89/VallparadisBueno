{{-- Vista del Dashboard (Taulell de Control) --}}
{{-- Pàgina principal després del login amb indicadors i activitat recent --}}
@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Taulell de Control')
@section('page-description', 'Benvingut de nou, ' . Auth::user()->nom)

@section('header-actions')
    {{-- Cerca i notificacions --}}
    <form action="{{ route('professionals.index') }}" method="GET" class="relative hidden md:block">
        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 font-bold">search</span>
        <input type="text" name="search" placeholder="Cerca professional (nom, DNI...)" class="pl-10 pr-4 py-2 bg-slate-100 border-none rounded-xl focus:ring-2 focus:ring-primary/20 w-80 text-sm transition-all focus:bg-white focus:shadow-sm">
    </form>
    <button class="w-10 h-10 flex items-center justify-center rounded-xl bg-white border border-orange-100 text-slate-400 hover:text-primary hover:border-primary/30 transition-all shadow-sm">
        <span class="material-symbols-outlined">notifications</span>
    </button>
@endsection

@section('content')
    {{-- ==================== --}}
    {{-- Indicadors ràpids (KPIs) --}}
    {{-- ==================== --}}
    <section class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white p-6 rounded-2xl border border-orange-50 shadow-sm hover:shadow-premium transition-all group">
            <div class="flex items-center justify-between mb-4">
                <div class="p-3 bg-blue-50 text-blue-600 rounded-xl group-hover:scale-110 transition-transform">
                    <span class="material-symbols-outlined">apartment</span>
                </div>
                <span class="text-[10px] font-bold text-green-600 bg-green-50 px-2 py-1 rounded-full uppercase tracking-wider">+{{ $nousCentres }} aquest mes</span>
            </div>
            <p class="text-slate-500 text-xs font-bold uppercase tracking-widest">Total Centres</p>
            <h3 class="text-3xl font-extrabold mt-1 font-display">{{ number_format($totalCentres, 0, ',', '.') }}</h3>
        </div>

        <div class="bg-white p-6 rounded-2xl border border-orange-50 shadow-sm hover:shadow-premium transition-all group">
            <div class="flex items-center justify-between mb-4">
                <div class="p-3 bg-orange-50 text-primary rounded-xl group-hover:scale-110 transition-transform">
                    <span class="material-symbols-outlined">groups</span>
                </div>
                <span class="text-[10px] font-bold text-green-600 bg-green-50 px-2 py-1 rounded-full uppercase tracking-wider">+{{ $nousProfessionals }} actius</span>
            </div>
            <p class="text-slate-500 text-xs font-bold uppercase tracking-widest">Professionals Actius</p>
            <h3 class="text-3xl font-extrabold mt-1 font-display">{{ number_format($totalProfessionals, 0, ',', '.') }}</h3>
        </div>

        <div class="bg-white p-6 rounded-2xl border border-orange-50 shadow-sm hover:shadow-premium transition-all group">
            <div class="flex items-center justify-between mb-4">
                <div class="p-3 bg-purple-50 text-purple-600 rounded-xl group-hover:scale-110 transition-transform">
                    <span class="material-symbols-outlined">auto_stories</span>
                </div>
                <span class="text-[10px] font-bold text-slate-500 bg-slate-50 px-2 py-1 rounded-full uppercase tracking-wider">Actius ara mateix</span>
            </div>
            <p class="text-slate-500 text-xs font-bold uppercase tracking-widest">Cursos en marxa</p>
            <h3 class="text-3xl font-extrabold mt-1 font-display">{{ number_format($totalCursos, 0, ',', '.') }}</h3>
        </div>
    </section>

    <section class="space-y-6">
        <div>
            <h2 class="text-lg font-bold font-display mb-4 text-slate-800">Accions Ràpides</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
                {{-- Botons de Creació: Restringits per a Responsable Tècnic --}}
                @if(!Auth::user()->esTecnic())
                    <a href="{{ route('centres.create') }}" class="flex items-center justify-center gap-2 bg-primary hover:bg-orange-600 text-white px-4 py-3 rounded-xl font-bold transition-all shadow-lg shadow-primary/20 active:scale-95 text-sm">
                        <span class="material-symbols-outlined text-xl">add_circle</span>
                        Nou Centre
                    </a>
                    <a href="{{ route('professionals.create') }}" class="flex items-center justify-center gap-2 bg-white border border-orange-100 text-slate-700 px-4 py-3 rounded-xl font-bold transition-all hover:border-primary/30 hover:text-primary shadow-sm active:scale-95 text-sm">
                        <span class="material-symbols-outlined text-xl">person_add</span>
                        Nou Professional
                    </a>
                @endif
                <a href="{{ route('cursos.create') }}" class="flex items-center justify-center gap-2 bg-white border border-orange-100 text-slate-700 px-4 py-3 rounded-xl font-bold transition-all hover:border-primary/30 hover:text-primary shadow-sm active:scale-95 text-sm">
                    <span class="material-symbols-outlined text-xl">auto_stories</span>
                    Nou Curs
                </a>
                <a href="{{ route('projectes.create') }}" class="flex items-center justify-center gap-2 bg-white border border-orange-100 text-slate-700 px-4 py-3 rounded-xl font-bold transition-all hover:border-primary/30 hover:text-primary shadow-sm active:scale-95 text-sm">
                    <span class="material-symbols-outlined text-xl">folder_open</span>
                    Nou Projecte
                </a>
                <a href="{{ route('comissions.create') }}" class="flex items-center justify-center gap-2 bg-white border border-orange-100 text-slate-700 px-4 py-3 rounded-xl font-bold transition-all hover:border-primary/30 hover:text-primary shadow-sm active:scale-95 text-sm">
                    <span class="material-symbols-outlined text-xl">groups</span>
                    Nova Comissió
                </a>
            </div>
        </div>

        <div>
            <h2 class="text-sm font-bold uppercase tracking-widest text-slate-400 mb-4">Exportacions</h2>
            <div class="flex flex-wrap gap-4">
                {{-- Botons d'Exportació --}}
                <a href="{{ route('exportar.taquilles') }}" class="flex items-center gap-2 bg-slate-100/50 hover:bg-slate-200/50 text-slate-600 px-5 py-2.5 rounded-xl font-bold transition-all active:scale-95 text-xs">
                    <span class="material-symbols-outlined text-lg">download</span>
                    Exportar Taquilles
                </a>
                <a href="{{ route('exportar.uniformitats') }}" class="flex items-center gap-2 bg-slate-100/50 hover:bg-slate-200/50 text-slate-600 px-5 py-2.5 rounded-xl font-bold transition-all active:scale-95 text-xs">
                    <span class="material-symbols-outlined text-lg">download</span>
                    Exportar Talles Uniformes
                </a>
                <a href="{{ route('exportar.material') }}" class="flex items-center gap-2 bg-slate-100/50 hover:bg-slate-200/50 text-slate-600 px-5 py-2.5 rounded-xl font-bold transition-all active:scale-95 text-xs">
                    <span class="material-symbols-outlined text-lg">download</span>
                    Materials Lliurats
                </a>
            </div>
        </div>
    </section>

    {{-- ==================== --}}
    {{-- Activitat Recient --}}
    {{-- ==================== --}}
    <div class="flex flex-col gap-8">
        {{-- Secció d'Activitat Recent que ara ocupa tot l'ample --}}
        <section class="bg-white rounded-2xl border border-orange-50 shadow-sm overflow-hidden">
            <div class="p-6 border-b border-orange-50 flex items-center justify-between bg-slate-50/30">
                <h2 class="text-lg font-bold font-display">Activitat Recent</h2>
                <button class="text-primary text-xs font-bold hover:underline uppercase tracking-widest">Veure-ho tot</button>
            </div>
            <div class="divide-y divide-orange-50">
                @forelse ($activitat as $act)
                    {{-- Cada bloc d'activitat dinàmica --}}
                    <div class="p-5 flex items-center gap-4 hover:bg-slate-50 transition-colors">
                        <div class="w-12 h-12 rounded-xl {{ $act['bg_color'] }} flex items-center justify-center {{ $act['text_color'] }} shrink-0">
                            <span class="material-symbols-outlined">{{ $act['icona'] }}</span>
                        </div>
                        <div class="flex-1">
                            <p class="text-slate-900 font-bold text-sm">{{ $act['titol'] }}</p>
                            <p class="text-slate-500 text-xs">{{ $act['subtitol'] }}</p>
                        </div>
                        <div class="text-right shrink-0">
                            <p class="text-[10px] font-bold text-slate-400 uppercase">{{ $act['data']->diffForHumans() }}</p>
                        </div>
                    </div>
                @empty
                    <div class="p-12 text-center text-slate-400">
                        <span class="material-symbols-outlined text-4xl mb-2">history</span>
                        <p class="text-sm font-bold">Sense activitat recent registrada</p>
                    </div>
                @endforelse
            </div>
        </section>
    </div>
@endsection
