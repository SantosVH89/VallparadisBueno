{{-- Layout principal de l'aplicació Vallparadís --}}
{{-- Conté la barra lateral, capçalera i estructura comuna a totes les pàgines internes --}}
<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>@yield('title', 'Intranet') | Fundació Vallparadís</title>

    {{-- Tailwind CSS (via CDN) --}}
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>

    {{-- Fonts: Outfit per a títols i Inter per a cos de text --}}
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Outfit:wght@400;600;700;800&display=swap" rel="stylesheet"/>

    {{-- Icons de Material Symbols --}}
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>

    {{-- Configuració de Tailwind --}}
    <script src="{{ asset('js/tailwind-config.js') }}"></script>

    {{-- Estils Personalitzats --}}
    <link rel="stylesheet" href="{{ asset('css/main.css') }}"/>

    {{-- Secció per afegir estils addicionals per pàgina --}}
    @stack('styles')
</head>
<body class="bg-primary-pastel text-slate-900 font-body">
    <div class="flex h-screen overflow-hidden">

        {{-- ======================= --}}
        {{-- BARRA LATERAL (SIDEBAR) --}}
        {{-- ======================= --}}
        <aside class="w-72 bg-white border-r border-orange-100 flex flex-col shadow-sm z-20">

            {{-- Capçalera amb logotip --}}
            <div class="p-6 border-b border-orange-50">
                <div class="flex items-center gap-3">
                    <img src="{{ asset('logo.png') }}" alt="Logo Fundació Vallparadís" class="h-10 w-auto">
                    <div>
                        <h1 class="text-sm font-bold font-display text-slate-900 leading-none">Vallparadís</h1>
                        <p class="text-[10px] text-primary mt-1 uppercase tracking-widest font-bold">Grup Sanitari</p>
                    </div>
                </div>
            </div>

            {{-- Menú de navegació --}}
            {{-- La variable $currentRoute ens permet marcar la pàgina activa --}}
            <nav class="flex-1 overflow-y-auto p-4 space-y-2">
                <a href="{{ route('dashboard') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all
                   {{ request()->routeIs('dashboard') ? 'bg-primary text-white font-bold shadow-md shadow-primary/20' : 'text-slate-600 hover:bg-primary-pastel hover:text-primary font-medium' }}">
                    <span class="material-symbols-outlined {{ request()->routeIs('dashboard') ? '' : 'text-slate-400' }}">dashboard</span>
                    <span>Dashboard</span>
                </a>

                {{-- El Responsable Tècnic no té accés a Centres ni Professionals des del menú lateral --}}
                @if(!Auth::user()->esTecnic())
                    <a href="{{ route('centres.index') }}"
                       class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all
                       {{ request()->routeIs('centres.*') ? 'bg-primary text-white font-bold shadow-md shadow-primary/20' : 'text-slate-600 hover:bg-primary-pastel hover:text-primary font-medium' }}">
                        <span class="material-symbols-outlined {{ request()->routeIs('centres.*') ? '' : 'text-slate-400' }}">apartment</span>
                        <span>Centres</span>
                    </a>
                    <a href="{{ route('professionals.index') }}"
                       class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all
                       {{ request()->routeIs('professionals.*') ? 'bg-primary text-white font-bold shadow-md shadow-primary/20' : 'text-slate-600 hover:bg-primary-pastel hover:text-primary font-medium' }}">
                        <span class="material-symbols-outlined {{ request()->routeIs('professionals.*') ? '' : 'text-slate-400' }}">badge</span>
                        <span>Professionals</span>
                    </a>
                @endif
                
                <a href="{{ route('cursos.index') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all
                   {{ request()->routeIs('cursos.*') ? 'bg-primary text-white font-bold shadow-md shadow-primary/20' : 'text-slate-600 hover:bg-primary-pastel hover:text-primary font-medium' }}">
                    <span class="material-symbols-outlined {{ request()->routeIs('cursos.*') ? '' : 'text-slate-400' }}">school</span>
                    <span>Cursos</span>
                </a>
                <a href="{{ route('projectes.index') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all
                   {{ request()->routeIs('projectes.*') ? 'bg-primary text-white font-bold shadow-md shadow-primary/20' : 'text-slate-600 hover:bg-primary-pastel hover:text-primary font-medium' }}">
                    <span class="material-symbols-outlined {{ request()->routeIs('projectes.*') ? '' : 'text-slate-400' }}">assignment</span>
                    <span>Projectes / Comissions</span>
                </a>
            </nav>

            {{-- Perfil d'usuari a la part inferior --}}
            <div class="p-4 border-t border-orange-50 bg-slate-50/50">
                <a href="{{ route('perfil') }}" class="flex items-center gap-3 p-3 rounded-xl hover:bg-white transition-all group">
                    <div class="w-10 h-10 rounded-full bg-primary/20 flex items-center justify-center text-primary font-bold border-2 border-white shadow-sm overflow-hidden">
                        <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->nom . ' ' . Auth::user()->cognom) }}&background=f27121&color=fff" alt="Perfil">
                    </div>
                    <div class="flex-1 overflow-hidden">
                        <p class="text-sm font-bold text-slate-900 truncate">{{ Auth::user()->nom }} {{ Auth::user()->cognom }}</p>
                        <p class="text-[10px] text-slate-500 font-bold uppercase tracking-tighter">{{ Auth::user()->rol->nom ?? 'Usuari' }}</p>
                    </div>
                    <span class="material-symbols-outlined text-slate-400 group-hover:text-primary transition-colors">settings</span>
                </a>
            </div>
        </aside>

        {{-- ===================== --}}
        {{-- CONTINGUT PRINCIPAL   --}}
        {{-- ===================== --}}
        <main class="flex-1 overflow-y-auto">

            {{-- Capçalera de la pàgina --}}
            <header class="sticky top-0 z-10 bg-white/80 backdrop-blur-md border-b border-orange-100 px-8 py-4 flex items-center justify-between">
                <div>
                    <h2 class="text-2xl font-bold font-display text-slate-900">@yield('page-title', 'Pàgina')</h2>
                    <p class="text-sm text-slate-500 font-medium">@yield('page-description', '')</p>
                </div>
                <div class="flex items-center gap-4">
                    {{-- Contingut de capçalera personalitzat per pàgina --}}
                    @yield('header-actions')

                    {{-- Botó de Logout --}}
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-10 h-10 flex items-center justify-center rounded-xl bg-orange-50 text-primary hover:bg-primary hover:text-white transition-all shadow-sm">
                            <span class="material-symbols-outlined">logout</span>
                        </button>
                    </form>
                </div>
            </header>

            {{-- Contingut específic de cada pàgina --}}
            <div class="p-8 max-w-7xl mx-auto space-y-8">
                @yield('content')
            </div>

            {{-- Peu de pàgina --}}
            <footer class="p-8 border-t border-orange-50 text-center">
                <p class="text-slate-400 text-[10px] font-bold uppercase tracking-widest">© 2026 Fundació Vallparadís • Intranet Corporativa</p>
            </footer>
        </main>
    </div>

    {{-- Secció per afegir scripts addicionals per pàgina --}}
    @stack('scripts')
</body>
</html>
