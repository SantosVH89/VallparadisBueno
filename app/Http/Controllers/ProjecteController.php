<?php

namespace App\Http\Controllers;

use App\Models\Projecte;
use Illuminate\Http\Request;

class ProjecteController extends Controller
{
    public function index()
    {
        $projectes = Projecte::orderBy('actiu', 'desc')->orderBy('data_inici', 'desc')->get();
        $comissions = \App\Models\Comissio::orderBy('actiu', 'desc')->orderBy('data_inici', 'desc')->get();
        // Recollirem aquestes variables d'alta / llistat en la vista conjunta de Projectes i Comissions
        return view('pages.projectes', compact('projectes', 'comissions'));
    }

    public function create()
    {
        return view('pages.form-projecte');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:150',
            'data_inici' => 'required|date',
            'responsable' => 'required|string|max:150',
            'descripcio' => 'nullable|string',
            'observacions' => 'nullable|string',
        ]);

        Projecte::create($validated);
        return redirect()->route('projectes.index')->with('success', 'Projecte creat correctament.');
    }

    public function edit(Projecte $projecte)
    {
        return view('pages.form-projecte', compact('projecte'));
    }

    public function update(Request $request, Projecte $projecte)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:150',
            'data_inici' => 'required|date',
            'responsable' => 'required|string|max:150',
            'descripcio' => 'nullable|string',
            'observacions' => 'nullable|string',
            'actiu' => 'boolean'
        ]);

        $projecte->update($validated);
        return redirect()->route('projectes.index')->with('success', 'Projecte actualitzat.');
    }

    public function destroy(Projecte $projecte)
    {
        $projecte->actiu = false;
        $projecte->save();

        return redirect()->back()->with('success', 'Projecte arxivat o descativat.');
    }
}
