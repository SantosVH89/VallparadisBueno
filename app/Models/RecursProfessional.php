<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RecursProfessional extends Model
{
    use HasFactory;
    
    protected $table = 'recursos_professionals';

    protected $fillable = [
        'user_id', 
        'num_taquilla', // Abans taquilla_num
        'codi_clau',    // Abans clau_codi
        'talla_samarreta', 
        'talla_pantalons', 
        'talla_sabata'
    ];

    /**
     * Relació: Dades del recurs vinculades a un Usuari
     */
    public function user()
    {
        return $this->belongsTo(Usuari::class);
    }
}
