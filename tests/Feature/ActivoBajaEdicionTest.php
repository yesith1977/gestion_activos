<?php

namespace Tests\Feature;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class ActivoBajaEdicionTest extends TestCase
{
    public function test_edit_page_redirects_when_asset_is_decommissioned(): void
    {
        $assetId = $this->createDecommissionedAsset();

        $response = $this->withoutMiddleware()
            ->get("/activos/{$assetId}/edit");

        $response->assertRedirect(route('activos.index'));
        $response->assertSessionHas('error', 'No se puede editar un activo dado de baja.');
    }

    public function test_update_does_not_change_a_decommissioned_asset(): void
    {
        $assetId = $this->createDecommissionedAsset();

        $response = $this->withoutMiddleware()
            ->put("/activos/{$assetId}", [
                'marca' => 'CAMBIO',
            ]);

        $response->assertRedirect(route('activos.index'));
        $response->assertSessionHas('error', 'No se puede editar un activo dado de baja.');
        $this->assertDatabaseHas('activos', [
            'idact' => $assetId,
            'marca' => 'ORIGINAL',
        ]);
    }

    private function createDecommissionedAsset(): int
    {
        Schema::create('movimiento', function (Blueprint $table): void {
            $table->increments('idmov');
            $table->string('movimiento');
        });

        Schema::create('activos', function (Blueprint $table): void {
            $table->increments('idact');
            $table->unsignedInteger('ultimo_mov')->nullable();
            $table->string('marca')->nullable();
        });

        DB::table('movimiento')->insert([
            'idmov' => 1,
            'movimiento' => 'DE BAJA',
        ]);

        return (int) DB::table('activos')->insertGetId([
            'ultimo_mov' => 1,
            'marca' => 'ORIGINAL',
        ], 'idact');
    }
}
