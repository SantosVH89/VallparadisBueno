<?php

namespace App\Http\Controllers;

use App\Models\RecursProfessional;
use App\Models\RenovacioUniformitat;
use App\Models\Usuari; // Canviat de User
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Controlador per gestionar les exportacions de dades en format CSV (Excel)
 */
class ExportController extends Controller
{
    /**
     * Genera un fitxer CSV compatible amb configuració europea d'Excel (;)
     */
    private function generarCSV($nomFitxer, $columnes, $dadesFunc)
    {
        $headers = [
            "Content-type"        => "text/csv; charset=UTF-8",
            "Content-Disposition" => "attachment; filename={$nomFitxer}.csv",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        return new StreamedResponse(function() use($columnes, $dadesFunc) {
            $file = fopen('php://output', 'w');
            
            // BOM UTF-8 per a compatibilitat amb Excel
            fputs($file, "\xEF\xBB\xBF");
            
            // Capçalera
            fputcsv($file, $columnes, ';');
            
            // Contingut de les files
            $dadesFunc($file);
            
            fclose($file);
        }, 200, $headers);
    }

    /**
     * Exportació de taquilles assignades als professionals
     */
    public function taquilles()
    {
        return $this->generarCSV('taquilles', ['Professional', 'Correu/Usuari', 'Num. Taquilla'], function($file) {
            // we use 'user' relationship defined in the model (belongsTo Usuari)
            $recursos = RecursProfessional::with('user')->whereNotNull('num_taquilla')->get();
            foreach ($recursos as $recurs) {
                fputcsv($file, [
                    $recurs->user->nom . ' ' . $recurs->user->cognom,
                    $recurs->user->email,
                    $recurs->num_taquilla // Abans taquilla_num
                ], ';');
            }
        });
    }

    /**
     * Exportació de talles per a la gestió d'uniformitat
     */
    public function uniformitats()
    {
        return $this->generarCSV('talles_uniformitats', ['Professional', 'Correu/Usuari', 'Samarreta', 'Pantalons', 'Sabata'], function($file) {
            $recursos = RecursProfessional::with('user')->get();
            foreach ($recursos as $recurs) {
                if ($recurs->talla_samarreta || $recurs->talla_pantalons || $recurs->talla_sabata) {
                    fputcsv($file, [
                        $recurs->user->nom . ' ' . $recurs->user->cognom,
                        $recurs->user->email,
                        $recurs->talla_samarreta ?? 'N/A',
                        $recurs->talla_pantalons ?? 'N/A',
                        $recurs->talla_sabata ?? 'N/A'
                    ], ';');
                }
            }
        });
    }

    /**
     * Exportació dels registres de material lliurat
     */
    public function material()
    {
        return $this->generarCSV('material_lliurat', ['Data', 'Personal Receptor', 'Material', 'Responsable Entrega'], function($file) {
            $renovacions = RenovacioUniformitat::with(['user', 'professionalEntrega'])->get();
            foreach ($renovacions as $renovacio) {
                fputcsv($file, [
                    $renovacio->data_renovacio,
                    $renovacio->user->nom . ' ' . $renovacio->user->cognom,
                    $renovacio->material_lliurat, // Abans material_entregat
                    $renovacio->professionalEntrega ? ($renovacio->professionalEntrega->nom . ' ' . $renovacio->professionalEntrega->cognom) : 'No consta',
                ], ';');
            }
        });
    }
}
