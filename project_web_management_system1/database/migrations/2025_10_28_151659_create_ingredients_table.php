<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('ingredients', function (Blueprint $table) {
        $table->id();
        $table->string('name')->unique();
        $table->string('unit')->default('pcs'); // e.g., kg, g, l, ml, pcs
        $table->decimal('stock_quantity', 10, 2)->default(0);
        $table->decimal('reorder_level', 10, 2)->default(10);
        $table->decimal('cost_per_unit', 8, 2)->default(0);
        $table->text('description')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ingredients');
    }
};