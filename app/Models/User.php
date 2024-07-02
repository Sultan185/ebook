<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'status',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];
    public function images()
    {
        return $this->morphMany(Image::class, 'imageable');
    }
    public function booksWhoSaved()
    {
        return $this->belongsToMany(Book::class, 'saves');
    }

    public function contacts()
    {
        return $this->hasMany(Contact::class);
    }
    public function ratings()
    {
        return $this->hasMany(Rating::class);
    }
   public function getAvatarUrlAttribute()
    {
    // avatar_url
    $avatar = $this->images()->where('type', 'avatar')->first();
    if (!$avatar) {
        return asset('images/default_avatar.png');
    } else {
            return asset('images/' . $avatar->src);
    }
}


}
