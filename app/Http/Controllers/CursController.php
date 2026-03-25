<?php

namespace App\Http\Controllers;

use App\Models\Curs;
use App\Models\Centre;
use Illuminate\Http\Request;

class CursController extends Controller
{
    public function index()
    {
        $cursos = Curs::with('centre')->orderBy('actiu', 'desc')->orderBy('data_inici', 'desc')->get();
        // Cridem la vista on hi haurà la graella o listat de cursos (Més endavant s'afegirà Drag & Drop al pas de l'Sprint 3, tal i com poso en documentacio)
        return view('pages.cursos', compact('cursos'));
    }

    public function create()
    {
        // Donem al formulari de cursos la llista de tots els Centres disponibles, seguint la norma "Els diferents centres estàn separats aïlladament"
        $centres = Centre::where('actiu', true)->get();
        return view('pages.form-curs', compact('centres'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'centre_id' => 'required|exists:centres,id',
            'nom' => 'required|string|max:150',
            'data_inici' => 'required|date',
            'data_fi' => 'nullable|date|after_or_equal:data_inici',
            'horari' => 'nullable|string|max:100',
            'objectius' => 'nullable|string',
        ]);

        Curs::create($validated);
        return redirect()->route('cursos.index')->with('success', 'Calendari de formació actualitzat sense extems.');
    }

    public function edit(Curs $curso)
    {
        $curs = $curso;
        $centres = Centre::where('actiu', true)->get();
        
        return view('pages.form-curs', compact('curs', 'centres'));
    }

    public function update(Request $request, Curs $curso)
    {
        $curs = $curso;
        
        $validated = $request->validate([
            'centre_id' => 'required|exists:centres,id',
            'nom' => 'required|string|max:150',
            'data_inici' => 'required|date',
            'data_fi' => 'nullable|date|after_or_equal:data_inici',
            'horari' => 'nullable|string|max:100',
            'objectius' => 'nullable|string',
            'actiu' => 'boolean'
        ]);

        $curs->update($validated);
        return redirect()->route('cursos.index')->with('success', 'Curs de formació re-ajustat.');
    }

    public function destroy(Curs $curso)
    {
        $curso->actiu = false;
        $curso->save();

        return redirect()->back()->with('success', 'Curs considerat inactiu.');
    }
}
