<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;


    protected $fillable = [
        'id',
        'status',
        'total_price',
        'total_pay',
        'total_return',
        'customer_name',
        'payment_type'
    ];

    public $incrementing = false;

    public function detailTransaction()
    {
        return $this->hasMany(DetailTransaction::class);
    }

    public function table()
    {
        return $this->belongsTo(Table::class, 'table_id');
    }

    public function waiter()
    {
        return $this->belongsTo(User::class, 'waiter_id');

    }

}
