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
        Schema::create('adoptions', function (Blueprint $table) {
            $table->id(); // id - INT AUTO_INCREMENT PRIMARY KEY
            $table->unsignedBigInteger('pet_id'); // pet_id - INT, FOREIGN KEY
            $table->unsignedBigInteger('user_id'); // user_id - INT, FOREIGN KEY
            $table->timestamp('adoption_date')->nullable(); // adoption_date - TIMESTAMP, nullable
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending'); // status - ENUM with default 'pending'
            $table->timestamps(); // created_at and updated_at - TIMESTAMP

            // Setting up foreign key constraints
            $table->foreign('pet_id')->references('id')->on('pets')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('adoptions');
    }
};
