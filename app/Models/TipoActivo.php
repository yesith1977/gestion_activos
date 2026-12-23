<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TipoActivo extends Model
{
    protected $table = 'tipo_activo';

    protected $primaryKey = 'idtipo';

    public $timestamps = false;

    public function activos()
    {
        return $this->hasMany(
            activos::class,
            'tipo_activo',
            'idtipo'
        );
    }
}