<?php

namespace App\Http\Controllers;

use App\Models\Comissio;
use Illuminate\Http\Request;

class ComissioController extends Controller
{
    // L'índex de Projectes compartirà la mateixa vista de Comissions tal i com es descrivia
    public function index()
    {
        return redirect()->route('projectes.index');
    }

    public function create()
    {
        return view('pages.form-comissio');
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

        Comissio::create($validated);
        // Retornem a la plana on tots dos viuen junts
        return redirect()->route('projectes.index')->with('success', 'Nova comissió establerta.');
    }

    public function edit(Comissio $comission)
    {
        $comissio = $comission; // Laravel ho mapetja per recursos
        return view('pages.form-comissio', compact('comissio'));
    }

    public function update(Request $request, Comissio $comission)
    {
        $comissio = $comission;

        $validated = $request->validate([
            'nom' => 'required|string|max:150',
            'data_inici' => 'required|date',
            'responsable' => 'required|string|max:150',
            'descripcio' => 'nullable|string',
            'observacions' => 'nullable|string',
            'actiu' => 'boolean'
        ]);

        $comissio->update($validated);
        return redirect()->route('projectes.index')->with('success', 'Comissió actualitzada.');
    }

    public function destroy(Comissio $comission)
    {
        $comission->actiu = false;
        $comission->save();

        return redirect()->back()->with('success', 'Comissió tancada exitósament.');
    }
}
