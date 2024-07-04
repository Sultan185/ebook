<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class Book extends Model
{
    use HasFactory;
    use HasTranslations;
    public $translatable = ['title'];
    protected $fillable = ['title', 'author_id', 'description', 'language', 'publication_year', 'category_id', 'failure_type', 'failure_id'];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function usersWhoSaved()
    {
        return $this->belongsToMany(User::class, 'saves');
    }
    public function author()
    {
        return $this->belongsTo(Author::class);
    }
    public function cart()
    {
        return $this->hasOne(Cart::class);
    }
    public function comments()
    {
        return $this->hasMany(Comment::class);
    }
    public function images()
    {
        return $this->morphMany(Image::class, 'imageable');
    }

    public function ratings()
    {
        return $this->morphMany(Rating::class, 'rateable');
    }
   


}
