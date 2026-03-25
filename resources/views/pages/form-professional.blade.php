{{-- Formulari per crear o editar un Professional (Usuari) --}}
@extends('layouts.app')

@section('title', isset($usuari) ? 'Editar Professional' : 'Nou Professional')
@section('page-title', isset($usuari) ? 'Editar Professional' : 'Nou Professional')
@section('page-description', isset($usuari) ? 'Modificar les dades del professional' : 'Registrar un nou professional')

@section('content')
    <div class="bg-white rounded-2xl border border-orange-50 shadow-sm p-8 max-w-4xl">
        {{-- Missatges d'error de validació --}}
        @if ($errors->any())
            <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-xl text-sm text-red-700">
                <p class="font-bold mb-1">Si us plau, corregeix els següents errors:</p>
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Formulari: l'acció canvia segons si estem creant o editant --}}
        <form method="POST" action="{{ isset($usuari) ? route('professionals.update', $usuari->id) : route('professionals.store') }}" class="space-y-6">
            @csrf
            {{-- Mètode PUT necessari per a actualitzacions en Laravel --}}
            @if(isset($usuari))
                @method('PUT')
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- Camps bàsics de dades personals --}}
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Nom</label>
                    <input type="text" name="nom" value="{{ old('nom', $usuari->nom ?? '') }}" placeholder="Ex: Marc"
                           class="w-full rounded-xl border border-slate-200 bg-slate-50/50 py-3 px-4 text-slate-900 focus:bg-white focus:border-primary focus:ring-4 focus:ring-primary/5 transition-all outline-none" required>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Cognom</label>
                    <input type="text" name="cognom" value="{{ old('cognom', $usuari->cognom ?? '') }}" placeholder="Ex: Soler i Pons"
                           class="w-full rounded-xl border border-slate-200 bg-slate-50/50 py-3 px-4 text-slate-900 focus:bg-white focus:border-primary focus:ring-4 focus:ring-primary/5 transition-all outline-none" required>
                </div>

                {{-- Dades de contacte i sistema --}}
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Correu Electrònic</label>
                    <input type="email" name="email" value="{{ old('email', $usuari->email ?? '') }}" placeholder="Ex: nom@vallparadis.cat"
                           class="w-full rounded-xl border border-slate-200 bg-slate-50/50 py-3 px-4 text-slate-900 focus:bg-white focus:border-primary focus:ring-4 focus:ring-primary/5 transition-all outline-none" required>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Telèfon</label>
                    <input type="text" name="telefon" value="{{ old('telefon', $usuari->telefon ?? '') }}" placeholder="Ex: 600 123 456"
                           class="w-full rounded-xl border border-slate-200 bg-slate-50/50 py-3 px-4 text-slate-900 focus:bg-white focus:border-primary focus:ring-4 focus:ring-primary/5 transition-all outline-none">
                </div>

                {{-- Selecció d'entitats vinculades --}}
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Centre Assignat</label>
                    <select name="centre_id" class="w-full rounded-xl border border-slate-200 bg-slate-50/50 py-3 px-4 text-slate-900 focus:bg-white focus:border-primary focus:ring-4 focus:ring-primary/5 transition-all outline-none" required>
                        <option value="">Selecciona un centre...</option>
                        @foreach($centres as $centre)
                            <option value="{{ $centre->id }}" {{ old('centre_id', $usuari->centre_id ?? '') == $centre->id ? 'selected' : '' }}>{{ $centre->nom }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Rol</label>
                    <select name="rol_id" class="w-full rounded-xl border border-slate-200 bg-slate-50/50 py-3 px-4 text-slate-900 focus:bg-white focus:border-primary focus:ring-4 focus:ring-primary/5 transition-all outline-none" required>
                        <option value="">Selecciona un rol...</option>
                        @foreach($rols as $rol)
                            <option value="{{ $rol->id }}" {{ old('rol_id', $usuari->rol_id ?? '') == $rol->id ? 'selected' : '' }}>{{ $rol->nom }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Estat de Vinculació</label>
                    <select name="estat_vinculacio" class="w-full rounded-xl border border-slate-200 bg-slate-50/50 py-3 px-4 text-slate-900 focus:bg-white focus:border-primary focus:ring-4 focus:ring-primary/5 transition-all outline-none">
                        <option value="actiu_estructura" {{ old('estat_vinculacio', $usuari->estat_vinculacio ?? '') == 'actiu_estructura' ? 'selected' : '' }}>Actiu (Estructura)</option>
                        <option value="suplencia_habitual" {{ old('estat_vinculacio', $usuari->estat_vinculacio ?? '') == 'suplencia_habitual' ? 'selected' : '' }}>Suplència Habitual</option>
                        <option value="baixa" {{ old('estat_vinculacio', $usuari->estat_vinculacio ?? '') == 'baixa' ? 'selected' : '' }}>Baixa</option>
                    </select>
                </div>

                {{-- Gestió de seguretat --}}
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        Contrasenya {{ isset($usuari) ? '(deixar en blanc per no canviar)' : '' }}
                    </label>
                    <input type="password" name="password" placeholder="Mínim 8 caràcters"
                           class="w-full rounded-xl border border-slate-200 bg-slate-50/50 py-3 px-4 text-slate-900 focus:bg-white focus:border-primary focus:ring-4 focus:ring-primary/5 transition-all outline-none" 
                           {{ isset($usuari) ? '' : 'required' }}>
                </div>
            </div>

            {{-- Gestió de Recursos (Taquilles i Talles) - Camps traduïts --}}
            <div class="mt-8 pt-8 border-t border-orange-50">
                <h3 class="text-base font-bold text-slate-800 mb-4 flex items-center gap-2">
                    <span class="material-symbols-outlined text-primary">inventory_2</span>
                    Recursos i Uniformitat
                </h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    {{-- Num. Taquilla --}}
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Núm. Taquilla</label>
                        <input type="text" name="num_taquilla" value="{{ old('num_taquilla', $usuari->recurs->num_taquilla ?? '') }}" placeholder="Ex: T-124"
                               class="w-full rounded-xl border border-slate-200 bg-slate-50/50 py-2 px-4 text-sm focus:bg-white focus:border-primary transition-all outline-none">
                    </div>
                    {{-- Talles d'uniformitat --}}
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Talla Samarreta</label>
                        <select name="talla_samarreta" class="w-full rounded-xl border border-slate-200 bg-slate-50/50 py-2 px-4 text-sm focus:bg-white focus:border-primary transition-all outline-none">
                            <option value="">No consta</option>
                            @foreach(['XS', 'S', 'M', 'L', 'XL', 'XXL'] as $t)
                                <option value="{{ $t }}" {{ (old('talla_samarreta', $usuari->recurs->talla_samarreta ?? '') == $t) ? 'selected' : '' }}>{{ $t }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Talla Pantalons</label>
                        <select name="talla_pantalons" class="w-full rounded-xl border border-slate-200 bg-slate-50/50 py-2 px-4 text-sm focus:bg-white focus:border-primary transition-all outline-none">
                            <option value="">No consta</option>
                            @foreach(['36', '38', '40', '42', '44', '46', '48', '50'] as $t)
                                <option value="{{ $t }}" {{ (old('talla_pantalons', $usuari->recurs->talla_pantalons ?? '') == $t) ? 'selected' : '' }}>{{ $t }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Talla Sabates</label>
                        <select name="talla_sabata" class="w-full rounded-xl border border-slate-200 bg-slate-50/50 py-2 px-4 text-sm focus:bg-white focus:border-primary transition-all outline-none">
                            <option value="">No consta</option>
                            @for($i = 35; $i <= 48; $i++)
                                <option value="{{ $i }}" {{ (old('talla_sabata', $usuari->recurs->talla_sabata ?? '') == $i) ? 'selected' : '' }}>{{ $i }}</option>
                            @endfor
                        </select>
                    </div>
                </div>
            </div>

            {{-- Botons d'acció --}}
            <div class="flex items-center gap-4 pt-6 border-t border-orange-50 mt-8">
                <button type="submit" id="btnSubmitProfessional" class="flex items-center gap-2 bg-primary hover:bg-orange-600 text-white px-6 py-3 rounded-xl font-bold transition-all shadow-lg shadow-primary/20 active:scale-95">
                    <span class="material-symbols-outlined text-xl">save_as</span>
                    {{ isset($usuari) ? 'Actualitzar Registre' : 'Formar Professional' }}
                </button>
                <a href="{{ route('professionals.index') }}" class="text-slate-500 hover:text-slate-700 font-bold transition-colors">Cancel·lar</a>
            </div>
        </form>
    </div>

    {{-- Script de validació i persistència local --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // LocalStorage per no perdre la feina en cas de tancament accidental
            const isEditMode = {{ isset($usuari) ? 'true' : 'false' }};
            const formKey = 'draft_professional';
            const formInputs = document.querySelectorAll('input:not([type="hidden"]):not([type="password"]), select');

            if (!isEditMode) {
                const savedData = localStorage.getItem(formKey);
                if (savedData) {
                    const parsedData = JSON.parse(savedData);
                    formInputs.forEach(input => {
                        if (parsedData[input.name]) {
                            input.value = parsedData[input.name];
                        }
                    });
                }

                formInputs.forEach(input => {
                    input.addEventListener('input', function() {
                        let currentData = JSON.parse(localStorage.getItem(formKey)) || {};
                        currentData[this.name] = this.value;
                        localStorage.setItem(formKey, JSON.stringify(currentData));
                    });
                });
            }

            // Validació amb Expressió Regular (Regex)
            const form = document.querySelector('form');
            form.addEventListener('submit', function(e) {
                const phoneRegex = /^[0-9]{9}$/;
                const nameRegex = /^[a-zA-ZÀ-ÿ\s]{2,100}$/;

                const tfInput = document.querySelector('input[name="telefon"]');
                const nomInput = document.querySelector('input[name="nom"]');
                
                let hasError = false;
                let errorMsg = '';

                if (tfInput && tfInput.value.trim() !== '' && !phoneRegex.test(tfInput.value.trim())) {
                    hasError = true;
                    errorMsg += '- El telèfon ha de contenir 9 dígits.\n';
                }

                if (nomInput && !nameRegex.test(nomInput.value.trim())) {
                    hasError = true;
                    errorMsg += '- El nom és invàlid o massa curt.\n';
                }

                if (hasError) {
                    e.preventDefault();
                    alert('Errors de validació:\n' + errorMsg);
                } else if (!isEditMode) {
                    localStorage.removeItem(formKey);
                }
            });
        });
    </script>
@endsection
