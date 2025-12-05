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
    Schema::create('rooms', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->text('description')->nullable();
        $table->json('features')->nullable(); // e.g. ["Screen Size","VR","Drinks"]
        $table->decimal('hourly_price', 10, 2)->default(0);
        $table->integer('capacity')->default(1);
        $table->enum('status', ['available','booked','cleaning'])->default('available');
        $table->json('images')->nullable(); // array of image paths
        $table->timestamps();
    });
}

    

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rooms');
    }
};
