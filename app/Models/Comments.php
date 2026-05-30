<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Comments extends Model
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
        'comment',
        'rating',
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

}