{{-- Vista de Login (Inici de Sessió) --}}
{{-- Aquesta pàgina NO usa el layout principal perquè no té sidebar --}}
<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Iniciar Sessió | Fundació Vallparadís</title>

    {{-- Tailwind CSS (via CDN) --}}
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>

    {{-- Fonts: Outfit per a títols i Inter per a cos de text --}}
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Outfit:wght@400;600;700;800&display=swap" rel="stylesheet"/>

    {{-- Icons --}}
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>

    {{-- Configuració de Tailwind Externa --}}
    <script src="{{ asset('js/tailwind-config.js') }}"></script>

    {{-- Estils Personalitzats Externs --}}
    <link rel="stylesheet" href="{{ asset('css/main.css') }}"/>
</head>
<body class="font-body bg-primary-pastel text-slate-900 min-h-screen flex items-center justify-center p-4">
    {{-- Contenidor principal amb efecte Premium --}}
    <div class="flex flex-col md:flex-row w-full max-w-5xl bg-white rounded-2xl shadow-premium overflow-hidden md:min-h-[650px] border border-orange-100">

        {{-- Part Esquerra: Branding i Visual --}}
        <div class="hidden md:flex md:w-1/2 relative bg-gradient-to-br from-white to-primary-pastel items-center justify-center p-12 overflow-hidden border-r border-orange-50">
            {{-- Cercle decoratiu inspirat en el logotip --}}
            <div class="absolute -top-24 -left-24 w-64 h-64 bg-primary/5 rounded-full blur-3xl"></div>
            <div class="absolute -bottom-24 -right-24 w-80 h-80 bg-primary/10 rounded-full blur-3xl"></div>

            <div class="relative z-10 text-center">
                <div class="mb-10 flex justify-center hover-scale">
                    {{-- Logotip oficial --}}
                    <img alt="Fundació Vallparadís Logo" class="max-w-[300px] h-auto" src="{{ asset('logo.png') }}"/>
                </div>
                <h1 class="text-4xl font-bold font-display text-slate-900 mb-6 leading-tight">Compromesos amb el <span class="text-primary">benestar</span></h1>
                <p class="text-slate-600 text-lg max-w-sm mx-auto mb-10">
                    Excel·lència en serveis socials i sanitaris des de 1991.
                </p>

                {{-- Targetes de valor amb micro-animacions --}}
                <div class="grid grid-cols-2 gap-6 mt-8">
                    <div class="p-6 bg-white rounded-xl shadow-sm border border-orange-50 hover-scale cursor-default">
                        <div class="w-12 h-12 bg-primary/10 rounded-lg flex items-center justify-center mx-auto mb-4">
                            <span class="material-symbols-outlined text-primary text-3xl">volunteer_activism</span>
                        </div>
                        <p class="text-xs font-bold uppercase tracking-widest text-primary">Compassió</p>
                    </div>
                    <div class="p-6 bg-white rounded-xl shadow-sm border border-orange-50 hover-scale cursor-default">
                        <div class="w-12 h-12 bg-primary/10 rounded-lg flex items-center justify-center mx-auto mb-4">
                            <span class="material-symbols-outlined text-primary text-3xl">medical_services</span>
                        </div>
                        <p class="text-xs font-bold uppercase tracking-widest text-primary">Expertesa</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Part Dreta: Formulari d'Accés --}}
        <main class="w-full md:w-1/2 p-8 md:p-16 flex flex-col justify-center bg-white">
            {{-- Logo visible només en mòbil --}}
            <div class="mb-12 md:hidden flex justify-center">
                <img alt="Fundació Vallparadís" class="h-14 w-auto object-contain" src="{{ asset('logo.png') }}"/>
            </div>

            {{-- Capçalera del Formulari --}}
            <div class="mb-10 text-center md:text-left">
                <h2 class="text-3xl font-bold font-display text-slate-900 tracking-tight">Benvingut de nou</h2>
                <div class="h-1 w-12 bg-primary mt-3 rounded-full hidden md:block"></div>
                <p class="text-slate-500 mt-4 text-sm md:text-base font-medium">Inicieu sessió per gestionar els serveis de la intranet</p>
            </div>

            {{-- Missatges d'error de validació --}}
            @if ($errors->any())
                <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-xl text-sm text-red-700">
                    <p class="font-bold mb-1">Hi ha hagut un error:</p>
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            {{-- Formulari de Login --}}
            <form action="{{ route('login.attempt') }}" class="space-y-6" id="loginForm" method="POST">
                @csrf

                {{-- Camp d'Email / Usuari --}}
                <div class="space-y-2">
                    <label class="block text-sm font-semibold text-slate-700" for="email">Correu electrònic o usuari</label>
                    <div class="relative group">
                        <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 text-xl transition-colors group-focus-within:text-primary">person</span>
                        <input class="block w-full rounded-xl border border-slate-200 bg-slate-50/50 py-3.5 pl-12 pr-4 text-slate-900 focus:bg-white focus:border-primary focus:ring-4 focus:ring-primary/5 transition-all outline-none placeholder:text-slate-400"
                               id="email" name="email" placeholder="nom@exemple.com" required type="email"
                               value="{{ old('email') }}"/>
                    </div>
                </div>

                {{-- Camp de Contrasenya --}}
                <div class="space-y-2">
                    <div class="flex items-center justify-between">
                        <label class="block text-sm font-semibold text-slate-700" for="password">Contrasenya</label>
                        <a class="text-xs font-bold text-primary hover:text-orange-600 transition-colors" href="#">Has oblidat la contrasenya?</a>
                    </div>
                    <div class="relative flex group">
                        <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 text-xl z-10 transition-colors group-focus-within:text-primary">lock</span>
                        <input class="block w-full rounded-xl border border-slate-200 bg-slate-50/50 py-3.5 pl-12 pr-4 text-slate-900 focus:bg-white focus:border-primary focus:ring-4 focus:ring-primary/5 transition-all outline-none placeholder:text-slate-400"
                               id="password" name="password" placeholder="La vostra contrasenya" required type="password"/>
                    </div>
                </div>

                {{-- Opcions d'accés --}}
                <div class="flex items-center">
                    <input class="h-5 w-5 rounded border-slate-300 text-primary focus:ring-primary/20 cursor-pointer transition-all" id="remember" name="remember" type="checkbox"/>
                    <label class="ml-3 block text-sm text-slate-600 font-medium cursor-pointer" for="remember">Recorda aquest dispositiu</label>
                </div>

                {{-- Botó d'Acció Principal --}}
                <button class="w-full flex items-center justify-center gap-2 py-4 px-6 rounded-xl shadow-lg shadow-primary/20 text-white bg-primary hover:bg-orange-600 transition-all active:scale-[0.98] group font-bold text-lg" type="submit">
                    <span>Inicia la sessió</span>
                    <span class="material-symbols-outlined text-xl group-hover:translate-x-1 transition-transform">arrow_forward</span>
                </button>
            </form>

            {{-- Peu de pàgina --}}
            <div class="mt-12 pt-8 text-center border-t border-slate-100">
                <p class="text-xs text-slate-400 leading-relaxed uppercase tracking-widest font-bold">
                    © 2026 Fundació Vallparadís
                </p>
                <div class="mt-4 flex justify-center space-x-6 text-xs font-bold text-slate-500">
                    <a class="hover:text-primary transition-colors" href="#">Privadesa</a>
                    <a class="hover:text-primary transition-colors" href="#">Contacte</a>
                    <a class="hover:text-primary transition-colors" href="#">Avís Legal</a>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
