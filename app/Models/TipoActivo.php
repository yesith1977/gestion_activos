<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TipoActivo extends Model
{
    protected $table = 'tipo_activo';

    protected $primaryKey = 'idtipo';

    public $timestamps = false;
}
