<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Registro extends Model
{
    protected $table = 'registro';

    protected $primaryKey = 'oidreg';

    public $timestamps = false;

    protected $fillable = [
        'rpm',
        'movimiento',
        'fecha_movimiento',
        'fecha_actual',
        'ciudad',
        'oficina',
        'nombrere',
        'guia',
        'observacion',
        'responsable',
    ];

    public function tipoMovimiento()
    {
        return $this->belongsTo(
            Movimiento::class,
            'movimiento',
            'idmov'
        );
    }

    public function activo(): BelongsTo
    {
        return $this->belongsTo(
            activos::class,
            'rpm',
            'rpm'
        );
    }

    public function usuarioResponsable()
    {
        return $this->belongsTo(
            User::class,
            'responsable',
            'cedula'
        );
    }
}
