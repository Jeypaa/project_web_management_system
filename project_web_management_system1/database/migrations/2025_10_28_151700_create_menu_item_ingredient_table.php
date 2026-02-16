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
    Schema::create('menu_item_ingredient', function (Blueprint $table) {
        $table->id();
        $table->foreignId('menu_item_id')->constrained();
        $table->foreignId('ingredient_id')->constrained();
        $table->decimal('quantity_needed', 10, 2); // How much of this ingredient is needed for one menu item
        $table->timestamps();
        
        $table->unique(['menu_item_id', 'ingredient_id']);
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('menu_item_ingredient');
    }
};