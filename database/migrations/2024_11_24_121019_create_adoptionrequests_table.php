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
        Schema::create('adoptionrequests', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Name of the adopter
            $table->string('email'); // Email of the adopter
            $table->text('address'); // Address of the adopter
            $table->string('phone_number'); // Phone number of the adopter
            $table->enum('family_status', ['Single', 'With Family']); // Are you single or with family?
            $table->string('dog_food'); // What will you feed your dog?
            $table->enum('accommodation_type', ['House', 'Apartment', 'Farm']); // Accommodation type
            $table->enum('house_ownership', ['Rented', 'Owned'])->nullable(); // My house is
            $table->boolean('has_pets')->default(false); // Do you currently have any pet(s) at home?
            $table->boolean('appointment_needed')->default(false); // Would you like us to fix an appointment for you to meet the pet?
            $table->foreignId('pet_id')->constrained('pets')->onDelete('cascade'); // Link to the pet being adopted
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('cascade'); // Link to the user (if applicable)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('adoptionrequests');
    }
};
