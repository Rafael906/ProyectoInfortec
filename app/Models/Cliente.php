<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Cliente
 *
 * @property $id
 * @property $nombre
 * @property $apellido
 * @property $ci
 * @property $telefono
 * @property $email
 * @property $direccion
 * @property $estado
 * @property $created_at
 * @property $updated_at
 *
 * @package App
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Cliente extends Model
{
    
    protected $perPage = 20;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = ['nombre', 'apellido', 'ci', 'telefono', 'email', 'direccion', 'estado'];
// Guardar el nombre en MAYÚSCULAS
    public function setNombreAttribute($value)
    {
        $this->attributes['nombre'] = mb_strtoupper(trim($value), 'UTF-8');
    }

    // Guardar el apellido en MAYÚSCULAS
    public function setApellidoAttribute($value)
    {
        $this->attributes['apellido'] = mb_strtoupper(trim($value), 'UTF-8');
    }

    // Guardar la dirección en MAYÚSCULAS
    public function setDireccionAttribute($value)
    {
        $this->attributes['direccion'] = mb_strtoupper(trim($value), 'UTF-8');
    }

    // Guardar el correo en minúsculas
    public function setEmailAttribute($value)
    {
        $this->attributes['email'] = mb_strtolower(trim($value), 'UTF-8');
    }

}
