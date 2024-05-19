<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Rating extends Model
{
    use HasFactory;
    protected $fillable = [
        'rating',
        'comment',
        'rateable_id',
        'rateable_type',
        'user_id',
        'status',
    ];

   public function rateable()
{
    return $this->morphTo();
}
public function user()
{
    return $this->belongsTo(User::class);
}
}
