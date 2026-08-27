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
        Schema::create('productos', function (Blueprint $table) {
            $table->id();
        $table->string('nombre', 100);
        $table->string('descripcion', 255)->nullable();
        $table->decimal('precio', 10, 2);
        $table->integer('stock')->default(0);
        $table->foreignId('categoria_id')->constrained('categorias')->onDelete('restrict');
        $table->foreignId('unidad_medida_id')->constrained('unidad_medidas')->onDelete('restrict');
        $table->boolean('estado')->default(true);
        $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('productos');
    }
};
