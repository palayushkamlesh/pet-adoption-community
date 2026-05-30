<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Adoptionrequests extends Model
{
    use HasFactory;
    /**
   * The attributes that are mass assignable.
   *
   * @var array<int, string>
   */
  protected $fillable = [
      'name',
      'email',
      'address',
      'phone_number',
      'family_status',
      'dog_food',
      'accommodation_type',
      'house_ownership',
      'has_pets',
      'appointment_needed',
      'pet_id',
      'user_id',
  ];
}
