<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class activos extends Model
{
    protected $table = 'activos';

    protected $primaryKey = 'idact';

    public $timestamps = false;

    protected $fillable = [
        'rpm',
        'marca',
        'serial_sn',
        'procesador',
        'velocidad',
        'ram',
        'tama_disco',
        'tipo_disco',
        'sis_operativo',
        'otros_programas',
        'fecha_ultimo_mov',
        'ultimo_mov',
        'tipo_activo',
        'ciudad_actual',
        'oficina_actual',
        'modelo',
        'capacidad',
        'e',
        'nc',
        'responsable',
        'estado',
    ];

    public function tipo()
    {
        return $this->belongsTo(
            TipoActivo::class,
            'tipo_activo',
            'idtipo'
        );
    }

    public function usuario()
    {
        return $this->belongsTo(
            User::class,
            'responsable',
            'cedula'
        );
    }

    public function ultimoMovimiento()
    {
        return $this->belongsTo(
            Movimiento::class,
            'ultimo_mov',
            'idmov'
        );
    }

    public function estaDadoDeBaja(): bool
    {
        return Str::upper(trim($this->ultimoMovimiento?->movimiento ?? '')) === 'DE BAJA';
    }
}
