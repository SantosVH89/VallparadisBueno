<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Curs extends Model
{
    use HasFactory;

    protected $table = 'cursos';

    protected $fillable = [
        'centre_id',
        'nom',
        'data_inici',
        'data_fi',
        'horari',
        'objectius',
        'actiu'
    ];

    public function centre()
    {
        return $this->belongsTo(Centre::class);
    }
}
