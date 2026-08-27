<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Proveedore
 *
 * @property $id
 * @property $nombre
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
class Proveedore extends Model
{
    
    protected $perPage = 20;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = ['nombre', 'telefono', 'email', 'direccion', 'estado'];

public function setnombreAttribute($value)
    {
        $this->attributes['nombre'] = mb_strtoupper(trim($value), 'UTF-8');
    }

public function setDireccionAttribute($value)
    {
        $this->attributes['direccion'] = mb_strtoupper(trim($value), 'UTF-8');
    }
    

}
