<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * Model per a la gestió d'usuaris (professionals)
 */
class Usuari extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    // Nom de la taula a la base de dades
    protected $table = 'usuaris';

    protected $fillable = [
        'centre_id',
        'rol_id',
        'nom',
        'cognom',
        'email',
        'password',
        'telefon',
        'correu_professional',
        'adreca',
        'estat_vinculacio',
        'actiu',
        'api_token',
    ];

    /**
     * Atributs ocults per a la serialització
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Mutacions de tipus per als camps
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Relació: L'usuari pertany a un Centre
     */
    public function centre()
    {
        return $this->belongsTo(Centre::class);
    }

    /**
     * Relació: L'usuari té un Rol assignat
     */
    public function rol()
    {
        return $this->belongsTo(Rol::class);
    }

    /**
     * Relació: L'usuari té dades de recursos (taquilles, talles)
     */
    public function recurs()
    {
        return $this->hasOne(RecursProfessional::class, 'user_id');
    }

    // ==========================================
    // Mètodes Auxiliars per a Rols i Permisos
    // ==========================================

    /**
     * Comprova si l'usuari és administrador
     */
    public function esAdmin(): bool
    {
        return $this->rol && $this->rol->nom === 'Administració';
    }

    /**
     * Comprova si l'usuari és de l'equip directiu
     */
    public function esDirectiu(): bool
    {
        return $this->rol && $this->rol->nom === 'Equip Directiu';
    }

    /**
     * Comprova si l'usuari té rol tècnic
     */
    public function esTecnic(): bool
    {
        return $this->rol && $this->rol->nom === 'Responsable Tècnic';
    }
}
