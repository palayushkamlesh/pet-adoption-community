<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pets extends Model
{
    use HasFactory;
      /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'pet_types_id',
        'name',
        'breed',
        'age',
        'size',
        'color',
        'description',
        'photo_url',
        'status',
    ];

    public function adoptions()
    {
        return $this->hasMany(Adoptions::class);
    }

    public function petype(): BelongsTo
{
    return $this->belongsTo(PetTypes::class, 'pet_types_id' , 'id');
}
}
