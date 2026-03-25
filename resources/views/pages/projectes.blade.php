{{-- Vista de Projectes i Comissions --}}
@extends('layouts.app')

@section('title', 'Projectes i Comissions')
@section('page-title', 'Projectes i Comissions')
@section('page-description', 'Gestió de projectes actius i comissions de treball')

@section('content')
    {{-- Capçalera i Botons d'Alta --}}
    @section('header-actions')
        <div class="flex gap-2">
            <a href="{{ route('projectes.create') }}" class="flex items-center gap-2 bg-primary hover:bg-orange-600 text-white px-4 py-2 rounded-xl font-bold transition-all shadow-lg shadow-primary/20 active:scale-95 text-sm uppercase tracking-wider">
                <span class="material-symbols-outlined text-xl">assignment_add</span>
                <span>Nou Projecte</span>
            </a>
            <a href="{{ route('comissions.create') }}" class="flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-xl font-bold transition-all shadow-lg shadow-blue-600/20 active:scale-95 text-sm uppercase tracking-wider">
                <span class="material-symbols-outlined text-xl">groups_3</span>
                <span>Nova Comissió</span>
            </a>
        </div>
    @endsection

    {{-- Llistat de Projectes --}}
    <h3 class="text-xl font-bold font-display text-slate-800 mb-4 flex items-center gap-2">
        <span class="material-symbols-outlined text-primary text-2xl">assignment</span> Projectes Actius
    </h3>
    <section class="bg-white rounded-2xl border border-orange-50 shadow-sm overflow-hidden mb-8">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/50 border-b border-orange-50">
                        <th class="px-6 py-4 text-[10px] font-bold text-slate-400 uppercase tracking-widest">Títol del Projecte</th>
                        <th class="px-6 py-4 text-[10px] font-bold text-slate-400 uppercase tracking-widest">Responsable</th>
                        <th class="px-6 py-4 text-[10px] font-bold text-slate-400 uppercase tracking-widest">Data d'Inici</th>
                        <th class="px-6 py-4 text-[10px] font-bold text-slate-400 uppercase tracking-widest text-center">Estat</th>
                        <th class="px-6 py-4 text-[10px] font-bold text-slate-400 uppercase tracking-widest text-right">Accions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-orange-50">
                    @forelse ($projectes as $projecte)
                        <tr class="hover:bg-primary-pastel/10 transition-colors">
                            <td class="px-6 py-4 font-bold text-slate-800 text-sm">{{ $projecte->nom }}</td>
                            <td class="px-6 py-4 text-slate-600 text-sm">{{ $projecte->responsable }}</td>
                            <td class="px-6 py-4 text-slate-500 text-sm">{{ \Carbon\Carbon::parse($projecte->data_inici)->format('d/m/Y') }}</td>
                            <td class="px-6 py-4 text-center">
                                @if($projecte->actiu)
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-green-50 text-green-700 uppercase tracking-wider">Actiu</span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-red-50 text-red-600 uppercase tracking-wider">Inactiu</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex justify-end gap-1">
                                    <a href="{{ route('projectes.edit', $projecte) }}" class="p-2 text-slate-400 hover:text-primary transition-all hover:bg-orange-50 rounded-xl">
                                        <span class="material-symbols-outlined text-lg">edit</span>
                                    </a>
                                    <form action="{{ route('projectes.destroy', $projecte) }}" method="POST" onsubmit="return confirm('Estàs segur que vols archivar aquest projecte?')">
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
                            <td colspan="4" class="px-6 py-8 text-center text-slate-400">
                                No hi ha cap projecte registrat.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    {{-- Llistat de Comissions --}}
    <h3 class="text-xl font-bold font-display text-slate-800 mb-4 flex items-center gap-2">
        <span class="material-symbols-outlined text-blue-500 text-2xl">groups_3</span> Comissions de Treball
    </h3>
    <section class="bg-white rounded-2xl border border-blue-50 shadow-sm overflow-hidden mb-8">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/50 border-b border-blue-50">
                        <th class="px-6 py-4 text-[10px] font-bold text-slate-400 uppercase tracking-widest">Sector / Comissió</th>
                        <th class="px-6 py-4 text-[10px] font-bold text-slate-400 uppercase tracking-widest">Responsable</th>
                        <th class="px-6 py-4 text-[10px] font-bold text-slate-400 uppercase tracking-widest">Constitució</th>
                        <th class="px-6 py-4 text-[10px] font-bold text-slate-400 uppercase tracking-widest text-center">Estat</th>
                        <th class="px-6 py-4 text-[10px] font-bold text-slate-400 uppercase tracking-widest text-right">Accions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-blue-50">
                    @forelse ($comissions as $comissio)
                        <tr class="hover:bg-blue-50/30 transition-colors">
                            <td class="px-6 py-4 font-bold text-slate-800 text-sm">{{ $comissio->nom }}</td>
                            <td class="px-6 py-4 text-slate-600 text-sm">{{ $comissio->responsable }}</td>
                            <td class="px-6 py-4 text-slate-500 text-sm">{{ \Carbon\Carbon::parse($comissio->data_inici)->format('d/m/Y') }}</td>
                            <td class="px-6 py-4 text-center">
                                @if($comissio->actiu)
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-green-50 text-green-700 uppercase tracking-wider">Activa</span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-red-50 text-red-600 uppercase tracking-wider">Tancada</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex justify-end gap-1">
                                    <a href="{{ route('comissions.edit', $comissio) }}" class="p-2 text-slate-400 hover:text-primary transition-all hover:bg-orange-50 rounded-xl">
                                        <span class="material-symbols-outlined text-lg">edit</span>
                                    </a>
                                    <form action="{{ route('comissions.destroy', $comissio) }}" method="POST" onsubmit="return confirm('Estàs segur que vols tancar aquesta comissió?')">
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
                            <td colspan="4" class="px-6 py-8 text-center text-slate-400">
                                No hi ha cap comissió registrada.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
