<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Comissio extends Model
{
    use HasFactory;

    // Nom específic a la BD perquè per defecte intentaria "comissios" en comptes de "comissions"
    protected $table = 'comissions';

    protected $fillable = [
        'nom',
        'data_inici',
        'responsable',
        'descripcio',
        'observacions',
        'actiu'
    ];
}
