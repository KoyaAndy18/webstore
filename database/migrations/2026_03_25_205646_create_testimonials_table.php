<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
// database/migrations/xxxx_create_testimonials_table.php
public function up()
{
    Schema::create('testimonials', function (Blueprint $table) {
        $table->id();
        $table->string('customer_name');
        $table->text('content');
        $table->integer('rating'); // 1-5
        $table->string('motorcycle_model')->nullable();
        $table->boolean('is_approved')->default(false);
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('testimonials');
    }
};
