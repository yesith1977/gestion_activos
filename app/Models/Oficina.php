<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Ciudad;

class Oficina extends Model
{
    protected $table = 'oficinas';

    protected $primaryKey = 'oidofi';

    public $timestamps = false;

    protected $fillable = [
        'idciu',
        'oficina',
        'sigla',
        'direccion',
    ];

    public function ciudad()
    {
        return $this->belongsTo(
            Ciudad::class,
            'idciu',
            'idciu'
        );
    }
}
