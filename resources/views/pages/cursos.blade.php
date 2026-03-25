{{-- Vista del Llistat de Cursos --}}
@extends('layouts.app')

@section('title', 'Directori de Cursos')
@section('page-title', 'Directori de Cursos')
@section('page-description', 'Gestió de les sessions formatives creades')

@section('header-actions')
    <a href="{{ route('cursos.create') }}" class="flex items-center gap-2 bg-primary hover:bg-orange-600 text-white px-4 py-2 rounded-xl font-bold transition-all shadow-lg shadow-primary/20 active:scale-95 text-sm uppercase tracking-wider">
        <span class="material-symbols-outlined text-xl">school</span>
        <span>Nou Curs</span>
    </a>
@endsection

@section('content')
    <section class="bg-white rounded-2xl border border-orange-50 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/50 border-b border-orange-50">
                        <th class="px-6 py-4 text-[10px] font-bold text-slate-400 uppercase tracking-widest">Títol del Curs</th>
                        <th class="px-6 py-4 text-[10px] font-bold text-slate-400 uppercase tracking-widest">Centre Organitzador</th>
                        <th class="px-6 py-4 text-[10px] font-bold text-slate-400 uppercase tracking-widest">Dates</th>
                        <th class="px-6 py-4 text-[10px] font-bold text-slate-400 uppercase tracking-widest text-center">Estat</th>
                        <th class="px-6 py-4 text-[10px] font-bold text-slate-400 uppercase tracking-widest text-right">Accions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-orange-50">
                    @forelse ($cursos as $curs)
                        <tr class="hover:bg-primary-pastel/10 transition-colors group">
                            <td class="px-6 py-4">
                                <p class="text-sm font-bold text-slate-800">{{ $curs->nom }}</p>
                            </td>
                            <td class="px-6 py-4 text-slate-500 text-sm">{{ $curs->centre->nom ?? 'Sense Centre' }}</td>
                            <td class="px-6 py-4 text-slate-600 text-sm">
                                Del {{ \Carbon\Carbon::parse($curs->data_inici)->format('d/m/Y') }} 
                                @if($curs->data_fi)
                                    al {{ \Carbon\Carbon::parse($curs->data_fi)->format('d/m/Y') }}
                                @endif
                            </td>
                            <td class="px-6 py-4 text-center">
                                @if($curs->actiu)
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-green-50 text-green-700 uppercase tracking-wider">Actiu</span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-red-50 text-red-600 uppercase tracking-wider">Inactiu</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex justify-end gap-1">
                                    <a href="{{ route('cursos.edit', $curs) }}" class="p-2 text-slate-400 hover:text-primary transition-all hover:bg-orange-50 rounded-xl">
                                        <span class="material-symbols-outlined text-lg">edit</span>
                                    </a>
                                    <form action="{{ route('cursos.destroy', $curs) }}" method="POST" onsubmit="return confirm('Estàs segur que vols desactivar aquest curs?')">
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
                                <span class="material-symbols-outlined text-4xl mb-2 block">history_edu</span>
                                <p class="font-bold">Cap curs planificat pel moment</p>
                                <p class="text-xs mt-1">Quan en registris un de nou, apareixerà aquí.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
