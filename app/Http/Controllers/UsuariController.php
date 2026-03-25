<?php

namespace App\Http\Controllers;

use App\Models\Usuari;
use App\Models\Centre;
use App\Models\Rol;
use App\Models\RecursProfessional;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

/**
 * Controlador per a la gestió dels usuaris del sistema (professionals)
 */
class UsuariController extends Controller
{
    /**
     * Llistat de professionals amb filtres
     */
    public function index(Request $request)
    {
        // Utilitzem el model Usuari (reanomenat des de User)
        $query = Usuari::with(['centre', 'rol']);

        // Filtre de cerca per text
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nom', 'like', "%{$search}%")
                  ->orWhere('cognom', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Filtre per centre assignat
        if ($request->filled('centre_id')) {
            $query->where('centre_id', $request->centre_id);
        }

        // Filtre per estat de vinculació
        if ($request->filled('estat')) {
            $query->where('estat_vinculacio', $request->estat);
        }

        // Ordenar per activitat i nom
        $professionals = $query->with('recurs')->orderBy('actiu', 'desc')->orderBy('nom', 'asc')->get();
        
        return view('pages.professionals', compact('professionals'));
    }

    /**
     * Formulari de creació de nou professional
     */
    public function create()
    {
        $centres = Centre::where('actiu', true)->get();
        $rols = Rol::all();
        return view('pages.form-professional', compact('centres', 'rols'));
    }

    /**
     * Guardar un nou professional i el seu recurs associat
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:100',
            'cognom' => 'required|string|max:100',
            'email' => 'required|email|unique:usuaris,email',
            'password' => 'required|string|min:8',
            'telefon' => 'nullable|string|max:20',
            'centre_id' => 'required|exists:centres,id',
            'rol_id' => 'required|exists:rols,id',
            'estat_vinculacio' => 'required|in:actiu_estructura,suplencia_habitual,baixa',
            'num_taquilla' => 'nullable|string|max:20',
            'talla_samarreta' => 'nullable|string|max:10',
            'talla_pantalons' => 'nullable|string|max:10',
            'talla_sabata' => 'nullable|string|max:10',
        ]);

        $validated['password'] = Hash::make($validated['password']);
        
        // Determinem activitat segons estat
        $validated['actiu'] = ($validated['estat_vinculacio'] != 'baixa');
        
        $usuari = Usuari::create($validated);

        // Creem les dades de recursos (taquilla, talles)
        RecursProfessional::updateOrCreate(
            ['user_id' => $usuari->id],
            [
                'num_taquilla' => $request->num_taquilla,
                'talla_samarreta' => $request->talla_samarreta,
                'talla_pantalons' => $request->talla_pantalons,
                'talla_sabata' => $request->talla_sabata,
            ]
        );

        return redirect()->route('professionals.index')->with('success', 'Professional registrat amb èxit.');
    }

    /**
     * Formulari d'edició
     */
    public function edit(Usuari $professional)
    {
        // Laravel fa el binding automàtic amb la ID a la ruta
        $usuari = $professional; 
        $centres = Centre::where('actiu', true)->get();
        $rols = Rol::all();
        return view('pages.form-professional', compact('usuari', 'centres', 'rols'));
    }

    /**
     * Mostrar el perfil detallat del professional
     */
    public function show(Usuari $professional)
    {
        // Passem el professional a la vista de perfil
        $usuari = $professional;
        return view('pages.perfil', compact('usuari'));
    }

    /**
     * Actualitzar dades existents
     */
    public function update(Request $request, Usuari $professional)
    {
        $usuari = $professional;

        $validated = $request->validate([
            'nom' => 'required|string|max:100',
            'cognom' => 'required|string|max:100',
            'email' => ['required', 'email', Rule::unique('usuaris')->ignore($usuari->id)],
            'telefon' => 'nullable|string|max:20',
            'centre_id' => 'required|exists:centres,id',
            'rol_id' => 'required|exists:rols,id',
            'estat_vinculacio' => 'required|in:actiu_estructura,suplencia_habitual,baixa',
            'num_taquilla' => 'nullable|string|max:20',
            'talla_samarreta' => 'nullable|string|max:10',
            'talla_pantalons' => 'nullable|string|max:10',
            'talla_sabata' => 'nullable|string|max:10',
        ]);

        if ($request->filled('password')) {
            $validated['password'] = Hash::make($request->password);
        }

        $validated['actiu'] = ($validated['estat_vinculacio'] != 'baixa');

        $usuari->update($validated);

        // Actualitzem recursos vinculats
        RecursProfessional::updateOrCreate(
            ['user_id' => $usuari->id],
            [
                'num_taquilla' => $request->num_taquilla,
                'talla_samarreta' => $request->talla_samarreta,
                'talla_pantalons' => $request->talla_pantalons,
                'talla_sabata' => $request->talla_sabata,
            ]
        );

        return redirect()->route('professionals.index')->with('success', 'Perfil del professional actualitzat.');
    }

    /**
     * Baixa lògica (desactivació)
     */
    public function destroy(Usuari $professional)
    {
        $professional->actiu = false;
        $professional->estat_vinculacio = 'baixa';
        $professional->save();

        return redirect()->back()->with('success', 'Professional donat de baixa.');
    }
}
