<?php

namespace Tests\Feature;

use App\Models\Registro;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class DashboardRecentMovementTest extends TestCase
{
    public function test_recent_movement_resolves_asset_type_from_its_rpm(): void
    {
        Schema::create('tipo_activo', function (Blueprint $table): void {
            $table->increments('idtipo');
            $table->string('nombreti');
        });

        Schema::create('activos', function (Blueprint $table): void {
            $table->increments('idact');
            $table->string('rpm');
            $table->unsignedInteger('tipo_activo');
        });

        Schema::create('registro', function (Blueprint $table): void {
            $table->increments('oidreg');
            $table->string('rpm');
        });

        DB::table('tipo_activo')->insert([
            'idtipo' => 2,
            'nombreti' => 'Monitor',
        ]);

        DB::table('activos')->insert([
            'idact' => 1,
            'rpm' => 'RPM-001',
            'tipo_activo' => 2,
        ]);

        DB::table('registro')->insert([
            'oidreg' => 1,
            'rpm' => 'RPM-001',
        ]);

        $movimiento = Registro::with('activo.tipo')->findOrFail(1);

        $this->assertSame('Monitor', $movimiento->activo?->tipo?->nombreti);
    }
}
