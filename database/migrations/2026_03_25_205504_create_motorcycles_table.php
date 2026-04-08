<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
// database/migrations/xxxx_create_motorcycles_table.php
public function up()
{
    Schema::create('motorcycles', function (Blueprint $table) {
        $table->id();
        $table->string('brand');
        $table->string('model');
        $table->integer('year');
        $table->decimal('price', 10, 2);
        $table->string('engine_size'); // e.g., "600cc", "1000cc"
        $table->string('color');
        $table->integer('mileage')->nullable();
        $table->text('description');
        $table->string('image')->nullable();
        $table->boolean('is_featured')->default(false);
        $table->boolean('is_available')->default(true);
        $table->timestamps();
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('motorcycles');
    }
};
