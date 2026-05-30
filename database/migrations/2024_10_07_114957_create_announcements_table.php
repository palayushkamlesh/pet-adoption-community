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
        Schema::create('announcements', function (Blueprint $table) {
            $table->id(); // Primary key
            $table->string('title'); // Announcement title
            $table->text('content'); // Announcement content or description
            $table->string('image_url')->nullable(); // Optional image for the announcement
            $table->enum('status', ['draft', 'published'])->default('draft'); // Draft or published
            $table->foreignId('created_by')->constrained('users')->onDelete('cascade'); // Reference to users table (who created)
            $table->timestamps(); // created_at and updated_at timestamps
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('announcements');
    }
};
