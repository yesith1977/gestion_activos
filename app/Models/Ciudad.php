<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ciudad extends Model
{
    protected $table = 'ciudades';

    protected $primaryKey = 'idciu';

    public $timestamps = false;

    protected $fillable = [
        'sigla',
        'nombrec'
    ];
}