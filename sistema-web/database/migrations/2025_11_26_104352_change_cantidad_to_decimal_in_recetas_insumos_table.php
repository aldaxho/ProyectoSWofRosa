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
        Schema::table('recetas_insumos', function (Blueprint $table) {
            $table->decimal('cantidad', 10, 2)->change();
            $table->decimal('desperdicio', 10, 2)->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('recetas_insumos', function (Blueprint $table) {
            $table->integer('cantidad')->change();
            $table->integer('desperdicio')->nullable()->change();
        });
    }
};
