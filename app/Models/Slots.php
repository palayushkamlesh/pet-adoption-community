<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Slots extends Model
{
    use HasFactory;
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'day',
        'start_time',
        'end_time',
        'gap_time',
        'is_available'
    ];

    public function appointments()
    {
        return $this->hasMany(Appointments::class);
    }

    public function scopeAvailable($query)
    {
        return $query->where('is_available', true);
    }
 
}
