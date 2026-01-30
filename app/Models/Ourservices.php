<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ourservices extends Model
{
    use HasFactory;

    protected $table = 'ourservices';

    protected $fillable = [
        'title',
        'tag1',
        'tag2',
        'tag3',
        'tag4',
        'image',
        'description',
        'description2',
    ];
}
