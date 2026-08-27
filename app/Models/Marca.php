<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Marca extends Model
{
    protected $perPage = 20;

    protected $fillable = [
        'nombre',
        'estado',
    ];
    public function productos()
    {
        return $this->hasMany(Producto::class, 'marca_id', 'id');
    }
}