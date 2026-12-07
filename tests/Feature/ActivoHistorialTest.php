<?php

namespace Tests\Feature;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ViewErrorBag;
use Tests\TestCase;

class ActivoHistorialTest extends TestCase
{
    public function test_details_page_shows_only_history_for_the_requested_asset(): void
    {
        $this->createHistoryTables();
        $this->createHistoryRecords();
        $this->app['view']->share('errors', new ViewErrorBag);

        $response = $this->withoutMiddleware()->get('/activos/1');

        $response->assertOk();
        $response->assertSee('Movimiento del activo');
        $response->assertSee('Ciudad del activo');
        $response->assertSee('Oficina del activo');
        $response->assertSee('Yesith Mondol');
        $response->assertDontSee('94507214');
        $response->assertDontSee('Recibe');
        $response->assertDontSee('Guía');
        $response->assertDontSee('Movimiento de otro activo');

        $movementHeaderPosition = strpos($response->getContent(), '<th>Movimiento</th>');
        $dateHeaderPosition = strpos($response->getContent(), '<th>Fecha</th>');

        $this->assertNotFalse($movementHeaderPosition);
        $this->assertNotFalse($dateHeaderPosition);
        $this->assertLessThan($dateHeaderPosition, $movementHeaderPosition);
    }

    private function createHistoryTables(): void
    {
        Schema::create('tipo_activo', function (Blueprint $table): void {
            $table->increments('idtipo');
            $table->string('nombreti');
        });

        Schema::create('activos', function (Blueprint $table): void {
            $table->increments('idact');
            $table->string('rpm');
            $table->unsignedInteger('tipo_activo')->nullable();
            $table->string('serial_sn')->nullable();
            $table->string('marca')->nullable();
            $table->string('modelo')->nullable();
            $table->string('responsable')->nullable();
            $table->boolean('estado')->nullable();
        });

        Schema::create('movimiento', function (Blueprint $table): void {
            $table->increments('idmov');
            $table->string('movimiento');
        });

        Schema::create('registro', function (Blueprint $table): void {
            $table->increments('oidreg');
            $table->string('rpm');
            $table->unsignedInteger('movimiento')->nullable();
            $table->string('fecha_movimiento')->nullable();
            $table->string('fecha_actual')->nullable();
            $table->unsignedInteger('ciudad')->nullable();
            $table->unsignedInteger('oficina')->nullable();
            $table->string('nombrere')->nullable();
            $table->string('guia')->nullable();
            $table->text('observacion')->nullable();
            $table->string('responsable')->nullable();
        });

        Schema::create('ciudades', function (Blueprint $table): void {
            $table->increments('idciu');
            $table->string('nombrec');
        });

        Schema::create('oficinas', function (Blueprint $table): void {
            $table->increments('oidofi');
            $table->string('oficina');
        });

        Schema::create('users', function (Blueprint $table): void {
            $table->increments('id');
            $table->string('cedula')->unique();
            $table->string('name');
        });
    }

    private function createHistoryRecords(): void
    {
        DB::table('tipo_activo')->insert([
            'idtipo' => 1,
            'nombreti' => 'Impresora',
        ]);

        DB::table('activos')->insert([
            ['idact' => 1, 'rpm' => 'RPM-001', 'tipo_activo' => 1],
            ['idact' => 2, 'rpm' => 'RPM-002', 'tipo_activo' => 1],
        ]);

        DB::table('movimiento')->insert([
            ['idmov' => 1, 'movimiento' => 'Movimiento del activo'],
            ['idmov' => 2, 'movimiento' => 'Movimiento de otro activo'],
        ]);

        DB::table('ciudades')->insert([
            'idciu' => 1,
            'nombrec' => 'Ciudad del activo',
        ]);

        DB::table('oficinas')->insert([
            'oidofi' => 1,
            'oficina' => 'Oficina del activo',
        ]);

        DB::table('users')->insert([
            'cedula' => '94507214',
            'name' => 'Yesith Mondol',
        ]);

        DB::table('registro')->insert([
            [
                'rpm' => 'RPM-001',
                'movimiento' => 1,
                'fecha_movimiento' => '2026-01-10',
                'fecha_actual' => null,
                'ciudad' => 1,
                'oficina' => 1,
                'nombrere' => null,
                'guia' => null,
                'observacion' => 'Registro correspondiente',
                'responsable' => '94507214',
            ],
            [
                'rpm' => 'RPM-002',
                'movimiento' => 2,
                'fecha_movimiento' => '2026-01-11',
                'fecha_actual' => null,
                'ciudad' => null,
                'oficina' => null,
                'nombrere' => null,
                'guia' => null,
                'observacion' => 'Registro de otro activo',
                'responsable' => null,
            ],
        ]);
    }
}
