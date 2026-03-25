{{-- Formulari d'Alta/Edició per Cursos de Formació --}}
@extends('layouts.app')

@section('title', isset($curs) ? 'Editar Curs' : 'Nou Curs')
@section('page-title', isset($curs) ? 'Editar Formació' : 'Nova Formació')
@section('page-description', isset($curs) ? 'Actualitzar detalls i calendari del curs' : 'Planificar una nova sessió de formació')

@section('content')
    <div class="bg-white rounded-2xl border border-orange-50 shadow-sm p-8 max-w-3xl">
        {{-- Missatges d'Error Genèrics (Provocats per Validació del Laravel) --}}
        @if ($errors->any())
            <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-xl text-sm text-red-700">
                <p class="font-bold mb-1">Sisplau, corregeix aquests problemes:</p>
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ isset($curs) ? route('cursos.update', $curs->id) : route('cursos.store') }}" class="space-y-6">
            @csrf
            @if(isset($curs))
                @method('PUT')
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- Nom de la Formació --}}
                <div class="md:col-span-2">
                    <label for="nom" class="block text-sm font-semibold text-slate-700 mb-2">Títol del Curs <span class="text-red-500">*</span></label>
                    <input type="text" id="nom" name="nom" value="{{ old('nom', $curs->nom ?? '') }}" placeholder="Ex: Riscos Biològics Nivel I"
                           class="w-full rounded-xl border border-slate-200 bg-slate-50/50 py-3 px-4 text-slate-900 focus:bg-white focus:border-primary focus:ring-4 focus:ring-primary/5 transition-all outline-none @error('nom') border-red-500 @enderror" required>
                </div>

                {{-- Select per Curs -> Assignació de Centre per part del Controlador --}}
                <div class="md:col-span-2">
                    <label for="centre_id" class="block text-sm font-semibold text-slate-700 mb-2">Ubicació (Centre Organitzador) <span class="text-red-500">*</span></label>
                    <div class="relative">
                        <select id="centre_id" name="centre_id" required
                                class="w-full rounded-xl border border-slate-200 bg-slate-50/50 py-3 pl-4 pr-10 appearance-none text-slate-900 focus:bg-white focus:border-primary focus:ring-4 focus:ring-primary/5 transition-all outline-none">
                            <option value="" disabled {{ !isset($curs) ? 'selected' : '' }}>Selecciona un centre en llista...</option>
                            @foreach($centres as $centre)
                                <option value="{{ $centre->id }}" {{ old('centre_id', $curs->centre_id ?? '') == $centre->id ? 'selected' : '' }}>
                                    {{ $centre->nom }} - {{ $centre->adreca }}
                                </option>
                            @endforeach
                        </select>
                        <span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none">expand_more</span>
                    </div>
                    <p class="text-xs font-semibold text-slate-400 mt-1 italic">Cada centre té aïllats els seus cursos</p>
                </div>

                {{-- Dates --}}
                <div class="md:col-span-1">
                    <label for="data_inici" class="block text-sm font-semibold text-slate-700 mb-2">Data Inicial <span class="text-red-500">*</span></label>
                    <input type="date" id="data_inici" name="data_inici" value="{{ old('data_inici', isset($curs) ? $curs->data_inici : date('Y-m-d')) }}" required
                           class="w-full rounded-xl border border-slate-200 bg-slate-50/50 py-3 px-4 text-slate-900 focus:bg-white focus:border-primary">
                </div>

                <div class="md:col-span-1">
                    <label for="data_fi" class="block text-sm font-semibold text-slate-700 mb-2">Data de Finalització (opcional)</label>
                    <input type="date" id="data_fi" name="data_fi" value="{{ old('data_fi', $curs->data_fi ?? '') }}"
                           class="w-full rounded-xl border border-slate-200 bg-slate-50/50 py-3 px-4 text-slate-900 focus:bg-white focus:border-primary focus:border-primary/50 transition-all outline-none">
                </div>

                {{-- Horarari general i detalls temporals --}}
                <div class="md:col-span-2">
                    <label for="horari" class="block text-sm font-semibold text-slate-700 mb-2">Descripció d'Horari</label>
                    <input type="text" id="horari" name="horari" value="{{ old('horari', $curs->horari ?? '') }}" placeholder="Ex: Dimarts i Dijous de 15:00 a 17:30"
                           class="w-full rounded-xl border border-slate-200 bg-slate-50/50 py-3 px-4 text-slate-900 focus:bg-white focus:border-primary focus:ring-4 focus:ring-primary/5 transition-all outline-none">
                </div>

                {{-- Informació Descriptiva i Metes --}}
                <div class="md:col-span-1">
                    <label for="objectius" class="block text-sm font-semibold text-slate-700 mb-2">Resum de Continguts i Objectius</label>
                    <textarea id="objectius" name="objectius" rows="3" placeholder="Pla marc referencial..."
                               class="w-full rounded-xl border border-slate-200 bg-slate-50/50 py-3 px-4 text-slate-900 focus:bg-white focus:border-primary transition-all outline-none resize-none">{{ old('objectius', $curs->objectius ?? '') }}</textarea>
                </div>

                {{-- Estat --}}
                <div class="md:col-span-1">
                    <label for="actiu" class="block text-sm font-semibold text-slate-700 mb-2">Estat del Curs</label>
                    <select id="actiu" name="actiu" class="w-full rounded-xl border border-slate-200 bg-slate-50/50 py-3 px-4 text-slate-900 focus:bg-white focus:border-primary transition-all outline-none">
                        <option value="1" {{ old('actiu', $curs->actiu ?? 1) == 1 ? 'selected' : '' }}>Actiu</option>
                        <option value="0" {{ old('actiu', $curs->actiu ?? 1) == 0 ? 'selected' : '' }}>Inactiu</option>
                    </select>
                </div>
            </div>

            <div class="flex items-center gap-4 pt-6 border-t border-orange-50 mt-8">
                <button type="submit" class="flex items-center gap-2 bg-primary hover:bg-orange-600 text-white px-6 py-3 rounded-xl font-bold transition-all shadow-lg shadow-primary/20 active:scale-95">
                    <span class="material-symbols-outlined text-xl">school</span>
                    {{ isset($curs) ? 'Actualitzar Sessió' : 'Donar d\'Alta el Curs' }}
                </button>
                <a href="{{ route('cursos.index') }}" class="text-slate-500 hover:text-slate-700 font-bold transition-colors">Abortar operació</a>
            </div>
        </form>
    </div>

    {{-- ============================================================== --}}
    {{-- APLICACIÓ DELS REQUISITS TÈCNICS DE JAVASCRIPT                 --}}
    {{-- ============================================================== --}}
    
    {{-- Inclusió de jQuery directament pel requisit --}}
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script>
        $(document).ready(function() {
            // 1. JSON INCRUSTAT (De Laravel cap a JS en una variable)
            const centresDisponibles = @json($centres);
            console.log("JSON incrustat rebut des del backend: ", centresDisponibles);

            // Trobar l'espai per escriure l'adreça i injectar-hi el P
            const ubicacioContainer = $('#centre_id').parent();
            const locationFeedback = $('<p id="adrecaFeedback" class="text-xs font-bold text-green-600 mt-2 hidden flex items-center gap-1"></p>');
            ubicacioContainer.after(locationFeedback);

            // 2. CAPTURA D'ESDEVENIMENTS I JQUERY AJAX
            $('#centre_id').on('change', function() {
                const centreSeleccionatId = $(this).val();

                if(centreSeleccionatId) {
                    locationFeedback.html('<span class="material-symbols-outlined text-xs animate-spin">refresh</span> Carregant dades del centre en viu...').removeClass('hidden text-green-600 text-red-500').addClass('text-slate-500 text-xs mt-2 flex items-center gap-1');

                    // 3. PROMESES PER PROCESSAR LA RESPOSTA AJAX
                    // La funció fetch() de JS és una promesa nativa, però el l'entregable
                    // demana específicament $.ajax de jQuery juntament amb Promeses ($.ajax retorna un Before/Thenable)
                    const promiseAjax = new Promise((resolve, reject) => {
                        $.ajax({
                            url: '/DAW/Ejecucion/Backend/public/api/centres/' + centreSeleccionatId,
                            type: 'GET',
                            dataType: 'json', // JSON Exigit
                            success: function(response) {
                                resolve(response);
                            },
                            error: function(error) {
                                reject(error);
                            }
                        });
                    });

                    // Resoldre la Promesa
                    promiseAjax.then((result) => {
                        // Promesa resolta (Success) -> Manipulació del DOM
                        if(result.status === 'success') {
                            const adreca = result.data.adreca ? result.data.adreca : 'Adreça no especificada.';
                            locationFeedback.html(`<span class="material-symbols-outlined text-xs">location_on</span> Exactament: ${adreca}`).removeClass('text-slate-500 text-red-500').addClass('text-green-600');
                        }
                    }).catch((error) => {
                        // Promesa rebutjada o Error Intern (Status != 2xx)
                        locationFeedback.html(`<span class="material-symbols-outlined text-xs">warning</span> No s'ha pogut obtenir la ubicació d'aquest centre en aquests moments.`).removeClass('text-slate-500 text-green-600').addClass('text-red-500');
                        console.error("Error recuperant el JSON de la API: ", error);
                    });
                }
            });

            // Disparar-lo de bon principi per si s'edita i ja té tria
            if($('#centre_id').val() !== null && $('#centre_id').val() !== '') {
                $('#centre_id').trigger('change');
            }
        });
    </script>
@endsection
