<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NoMeja extends Model
{
    use HasFactory;
    protected $table = 'tables';
    protected $primaryKey = 'id';
    public $incrementing = false;
    public $timestamps = true;
    protected $quarded = [];
}
