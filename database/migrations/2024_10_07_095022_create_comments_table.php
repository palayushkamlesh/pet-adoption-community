<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB; // Import the DB facade

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('comments', function (Blueprint $table) {
            $table->id(); // id - INT AUTO_INCREMENT PRIMARY KEY
            $table->unsignedBigInteger('pet_id'); // pet_id - INT, FOREIGN KEY
            $table->unsignedBigInteger('user_id'); // user_id - INT, FOREIGN KEY
            $table->text('comment'); // comment - TEXT NOT NULL
            $table->float('rating'); // rating - INT (will be constrained)
            $table->timestamps(); // created_at and updated_at - TIMESTAMP

            // Setting up foreign key constraints
            $table->foreign('pet_id')->references('id')->on('pets')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });

        // Adding check constraint for rating (1 to 5) using raw SQL
        DB::statement('ALTER TABLE comments ADD CONSTRAINT chk_rating CHECK (rating >= 1 AND rating <= 5)');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Drop the check constraint before dropping the table
        DB::statement('ALTER TABLE comments DROP CONSTRAINT chk_rating');
        Schema::dropIfExists('comments');
    }
};