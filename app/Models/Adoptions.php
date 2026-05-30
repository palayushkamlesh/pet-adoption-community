<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Adoptions extends Model
{
    use HasFactory;
      /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'pet_id',
        'user_id',
        'adoption_date',
        'status',
    ];

    // Adoption.php (Model)

protected $casts = [
    'adoption_date' => 'datetime',
];


    public function pets()
{
    return $this->belongsTo(Pets::class,'pet_id','id');
}
    public function users()
{
    return $this->belongsTo(Users::class,'user_id','id');
}

public function petTypes()
{
    return $this->pets->belongsTo(PetTypes::class, 'pet_types_id');
}
}