<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Author extends Model
{
    use HasFactory;
    use HasTranslations;
    public $translatable = ['name','description'];
    protected $fillable = [
        'name',
        'description',
    ];
    public function ratings()
    {
        return $this->morphMany(Rating::class, 'rateable');
    }
    public function books()
    {
        return $this->hasMany(Book::class);
    }
    public function image()
    {
        return $this->morphMany(Image::class, 'imageable');
    }


}
