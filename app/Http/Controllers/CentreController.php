<?php

namespace App\Http\Controllers;

use App\Models\Centre;
use App\Http\Requests\StoreCentreRequest;
use App\Http\Requests\UpdateCentreRequest;
use Illuminate\Http\Request;

class CentreController extends Controller
{
    /**
     * Llistar centres actius i inactius
     */
    public function index(Request $request)
    {
        $query = Centre::query();
        
        // Filtrat per text de cerca
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nom', 'like', "%{$search}%")
                  ->orWhere('adreca', 'like', "%{$search}%");
            });
        }

        // Filtrat per estat (Actiu/Inactiu/Tots)
        if ($request->has('estat') && $request->estat !== 'tots') {
            $query->where('actiu', $request->estat);
        }

        $centres = $query->orderBy('actiu', 'desc')->orderBy('nom', 'asc')->get();

        return view('pages.centres', compact('centres'));
    }

    /**
     * Mostra formulari buit per creació
     */
    public function create()
    {
        return view('pages.form-centre');
    }

    /**
     * Processa el POST per guardar un centre nou a la BD
     */
    public function store(StoreCentreRequest $request)
    {
        // StoreCentreRequest ja ens retorna les dades validades i netes
        $validatedData = $request->validated();
        
        Centre::create($validatedData);

        return redirect()->route('centres.index')->with('success', 'Centre creat correctament!');
    }

    /**
     * Mostra els detalls... no aplicable generalment ja que usem taula
     */
    public function show(Centre $centre)
    {
        return view('pages.form-centre', compact('centre'));
    }

    /**
     * Mostra formulari d'edició carregant l'entitat a sota
     */
    public function edit(Centre $centre)
    {
        return view('pages.form-centre', compact('centre'));
    }

    /**
     * Processa el PUT per actualitzar les dades (Update)
     */
    public function update(UpdateCentreRequest $request, Centre $centre)
    {
        // Només els camps que canvien s'actualitzaran per seguretat
        $centre->update($request->validated());

        return redirect()->route('centres.index')->with('success', 'Centre actualitzat correctament!');
    }

    /**
     * Eliminar (esborrat lògic per desactivar)
     */
    public function destroy(Centre $centre)
    {
        // En lloc de fer delete() (esborrat permanent), el transformem a inactiu.
        // D'aquesta manera no trenquem res de RRHH a nivell històric.
        $centre->actiu = false;
        $centre->save();

        return back()->with('success', 'Centre donat de baixa.');
    }
}
