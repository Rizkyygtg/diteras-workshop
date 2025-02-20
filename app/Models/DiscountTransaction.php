<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DiscountTransaction extends Model
{
    use HasFactory;
    protected $table = 'discount_transaction';
    protected $primaryKey = 'id';
    protected $guarded = [];
}
