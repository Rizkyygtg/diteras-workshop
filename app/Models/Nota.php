<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Nota extends Model
{
    use HasFactory;

    protected $table = 'nota';
    protected $fillable = [
        'daily_number',
        'category',
        'title',
        'content',
        'date',
        'total',
        'file_path',
    ];
}