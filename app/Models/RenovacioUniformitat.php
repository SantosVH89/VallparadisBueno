<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RenovacioUniformitat extends Model
{
    use HasFactory;

    // Nom de la taula en català i plural
    protected $table = 'renovacions_uniformitat';
    
    protected $fillable = [
        'user_id', 
        'data_renovacio', 
        'professional_entrega_id', 
        'material_lliurat', // Abans material_entregat
        'ruta_arxiu'        // Abans arxiu_path
    ];

    /**
     * Relació: La renovació pertany a un Usuari
     */
    public function user()
    {
        return $this->belongsTo(Usuari::class, 'user_id');
    }

    /**
     * Relació: Professional que ha realitzat l'entrega
     */
    public function professionalEntrega()
    {
        return $this->belongsTo(Usuari::class, 'professional_entrega_id');
    }
}
