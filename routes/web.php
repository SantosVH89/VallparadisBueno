<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

// ================================
// RUTES PÚBLIQUES (Sense autenticació)
// ================================

// Pàgina de Login (formulari)
Route::get('/', [AuthController::class, 'showLogin'])->name('login');
Route::get('/login', [AuthController::class, 'showLogin']);

// Processar el formulari de Login
Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');

// ================================
// RUTES PROTEGIDES (Requeixen autenticació)
// ================================
Route::middleware('auth')->group(function () {

    // Tancar sessió
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Dashboard principal: Obtenció d'indicadors i activitat recent
    Route::get('/dashboard', function () {
        // Comptadors d'entitats (Centres)
        $totalCentres = \App\Models\Centre::count();
        $nousCentres = \App\Models\Centre::whereMonth('created_at', now()->month)->count();

        // Comptadors de Professionals usant el nou model 'Usuari'
        $totalProfessionals = \App\Models\Usuari::where('actiu', true)->count();
        $nousProfessionals = \App\Models\Usuari::where('actiu', true)->whereMonth('created_at', now()->month)->count();

        $totalCursos = \App\Models\Curs::count() ?? 0;

        // Recollida de l'activitat recent per mostrar al taulell
        $recentCentres = \App\Models\Centre::latest()->take(5)->get()->map(function($item) {
            return [
                'titol' => 'Nou Centre: ' . $item->nom,
                'subtitol' => 'Registrat a ' . ($item->adreca ?? 'Adreça no especificada'),
                'icona' => 'apartment',
                'bg_color' => 'bg-blue-50',
                'text_color' => 'text-blue-600',
                'data' => $item->created_at
            ];
        });

        $recentPros = \App\Models\Usuari::latest()->take(5)->get()->map(function($item) {
            return [
                'titol' => 'Nou Professional: ' . $item->nom . ' ' . $item->cognom,
                'subtitol' => 'Incorporació al sector sanitari',
                'icona' => 'person_add',
                'bg_color' => 'bg-orange-50',
                'text_color' => 'text-primary',
                'data' => $item->created_at
            ];
        });

        $recentCursos = \App\Models\Curs::latest()->take(5)->get()->map(function($item) {
            return [
                'titol' => 'Formació Planificada: ' . $item->nom,
                'subtitol' => 'Inici previst: ' . \Carbon\Carbon::parse($item->data_inici)->format('d/m/Y'),
                'icona' => 'history_edu',
                'bg_color' => 'bg-purple-50',
                'text_color' => 'text-purple-600',
                'data' => $item->created_at
            ];
        });

        $recentProjectes = \App\Models\Projecte::latest()->take(5)->get()->map(function($item) {
            return [
                'titol' => 'Nou Projecte: ' . $item->nom,
                'subtitol' => 'Responsable: ' . $item->responsable,
                'icona' => 'folder_open',
                'bg_color' => 'bg-green-50',
                'text_color' => 'text-green-600',
                'data' => $item->created_at
            ];
        });

        // Consolidació de l'activitat per data
        $activitat = $recentCentres
            ->concat($recentPros)
            ->concat($recentCursos)
            ->concat($recentProjectes)
            ->sortByDesc('data')
            ->take(8);

        return view('pages.dashboard', compact(
            'totalCentres', 'nousCentres', 
            'totalProfessionals', 'nousProfessionals', 
            'totalCursos',
            'activitat'
        ));
    })->name('dashboard');

    // ==========================================
    // Centres (CRUD complet protegit)
    // ==========================================
    Route::resource('centres', App\Http\Controllers\CentreController::class);

    // ==========================================
    // Exportacions (Taquilles / Talles / Materials) Excel/CSV compatibles
    // ==========================================
    Route::get('/exportar/taquilles', [App\Http\Controllers\ExportController::class, 'taquilles'])->name('exportar.taquilles');
    Route::get('/exportar/uniformitats', [App\Http\Controllers\ExportController::class, 'uniformitats'])->name('exportar.uniformitats');
    Route::get('/exportar/material', [App\Http\Controllers\ExportController::class, 'material'])->name('exportar.material');

    // ==========================================
    // Lliurament de Material (Uniformitat)
    // ==========================================
    Route::get('/material/lliurar', [App\Http\Controllers\RenovacioUniformitatController::class, 'create'])->name('material.create');
    Route::post('/material/lliurar', [App\Http\Controllers\RenovacioUniformitatController::class, 'store'])->name('material.store');

    // ==========================================
    // Professionals (Usuaris interns CRUD)
    // ==========================================
    Route::resource('professionals', App\Http\Controllers\UsuariController::class);

    // ==========================================
    // Projectes, Comissions i Cursos (CRUDs)
    // ==========================================
    Route::resource('projectes', App\Http\Controllers\ProjecteController::class);
    Route::resource('comissions', App\Http\Controllers\ComissioController::class);
    Route::resource('cursos', App\Http\Controllers\CursController::class);

    // ==========================================
    // API Interna (per tasques jQuery AJAX)
    // ==========================================
    Route::get('/api/centres/{id}', function ($id) {
        $centre = \App\Models\Centre::find($id);
        if ($centre) {
            // Laravel s'encarrega d'empaquetar-ho automàticament a JSON
            return response()->json([
                'status' => 'success',
                'data' => $centre
            ]);
        }
        return response()->json(['status' => 'error'], 404);
    })->name('api.centre.info');

    // ==========================================
    // Perfil de l'usuari
    // ==========================================
    Route::get('/perfil', function () {
        return view('pages.perfil');
    })->name('perfil');
});
