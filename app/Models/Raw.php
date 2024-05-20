<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Raw extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'picture'
    ];
    protected $table = 'raw_material';
}
