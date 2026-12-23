<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UsuarioConexion extends Model
{
    protected $connection = 'pgsql';

    protected $table = 'usuarios_conexiones';

    protected $fillable = [
        'email',
        'conexion',
    ];
}
