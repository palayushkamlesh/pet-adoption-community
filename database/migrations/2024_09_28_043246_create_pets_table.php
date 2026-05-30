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
        Schema::create('pets', function (Blueprint $table) {
            $table->id(); // id - INT AUTO_INCREMENT PRIMARY KEY
            $table->bigInteger('pet_types_id');
            $table->string('name'); // name - VARCHAR, NOT NULL
            $table->string('breed')->nullable(); // breed - VARCHAR, nullable
            $table->integer('age')->nullable(); // age - INT, nullable
            $table->enum('size', ['small', 'medium', 'large'])->nullable(); // size - ENUM, nullable
            $table->string('color')->nullable(); // color - VARCHAR, nullable
            $table->text('description')->nullable(); // description - TEXT, nullable
            $table->string('photo_url')->nullable(); // photourl - VARCHAR, nullable
            $table->enum('status', ['available', 'adopted'])->default('available'); // status - ENUM with default 'available'
            $table->timestamps(); // created_at and updated_at - TIMESTAMP
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pets');
    }
};
