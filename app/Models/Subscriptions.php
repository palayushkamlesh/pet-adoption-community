<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subscriptions extends Model
{
    use HasFactory;
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'plan_id',
        'start_date',
        'end_date',
        'status',
        'payment_id',
    ];

    public function users() {
        return $this->belongsTo(Users::class,'user_id','id');
    }
    public function plans() {
        return $this->belongsTo(Plans::class,'plan_id','id');
    }
    

}
