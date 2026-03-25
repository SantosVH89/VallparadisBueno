<?php

namespace App\Http\Controllers;

use App\Models\RenovacioUniformitat;
use App\Models\Usuari;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Controlador per gestionar els lliuraments de material d'uniformitat
 */
class RenovacioUniformitatController extends Controller
{
    /**
     * Mostra el formulari per registrar un lliurament de material
     */
    public function create(Request $request)
    {
        $usuari = null;
        if ($request->has('user_id')) {
            $usuari = Usuari::findOrFail($request->user_id);
        }
        
        // Obtenim només els professionals actius per al selector
        $professionals = Usuari::where('actiu', true)->orderBy('nom')->get();
        return view('pages.form-material', compact('usuari', 'professionals'));
    }

    /**
     * Desa el registre de lliurament a la base de dades
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:usuaris,id',
            'data_renovacio' => 'required|date',
            'material_lliurat' => 'required|string', // Camp traduït
        ]);

        // El professional que entrega és l'usuari autenticat actual (responsable)
        $validated['professional_entrega_id'] = Auth::id();

        RenovacioUniformitat::create($validated);

        return redirect()->route('professionals.index')->with('success', 'Lliurament de material registrat correctament.');
    }
}
