<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::table('unidad_medidas', function (Blueprint $table) {
        $table->string('nombre', 50)->after('id');
        $table->string('abreviatura', 10)->after('nombre');
        $table->boolean('estado')->default(true)->after('abreviatura');
    });
}

public function down(): void
{
    Schema::table('unidad_medidas', function (Blueprint $table) {
        $table->dropColumn(['nombre', 'abreviatura', 'estado']);
    });
}
};
