<?php

namespace App\Models;

use App\Models\Image;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Translatable\HasTranslations;

class Category extends Model
{
    use HasFactory,HasApiTokens;
    use HasTranslations;
    public $translatable = ['category_name'];
    protected $fillable = [  'category_name'];


    public function books()
    {
        return $this->hasMany(Book::class);
    }

    public function images()
    {
        return $this->morphMany(Image::class, 'imageable');
    }
}
