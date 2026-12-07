<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Movimiento extends Model
{
    protected $table = 'movimiento';

    protected $primaryKey = 'idmov';

    public $timestamps = false;
}
