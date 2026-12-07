<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('oficinas', function (Blueprint $table) {
            $table->integer('idciu')->nullable();
            $table->foreign('idciu')
                ->references('idciu')
                ->on('ciudades');
        });
    }

    public function down(): void
    {
        Schema::table('oficinas', function (Blueprint $table) {
            $table->dropForeign(['idciu']);
            $table->dropColumn('idciu');
        });
    }
};
