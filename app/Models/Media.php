<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use function PHPSTORM_META\type;

class Media extends Model
{
    use HasFactory;
    protected $fillable = ['file_path','type', 'book_id'];

    public function book()
    {
        return $this->belongsTo(Book::class);
    }


}
