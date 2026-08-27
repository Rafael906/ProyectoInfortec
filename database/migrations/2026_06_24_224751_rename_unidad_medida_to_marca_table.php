<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::rename('unidad_medidas', 'marcas');
    }

    public function down(): void
    {
        Schema::rename('marcas', 'unidad_medidas');
    }
};