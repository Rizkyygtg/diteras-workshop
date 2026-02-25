<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\SoftDeletes;

class Transaction extends Model
{
    use HasFactory, SoftDeletes;


    // protected $fillable = [
    //     'id',
    //     'status',
    //     'total_price',
    //     'total_pay',
    //     'status_pesanan',
    //     'waiter_id',
    //     'table_id',
    //     'total_return',
    //     'customer_name',
    //     'payment_type'
    // ];

    protected $guarded = [];

    public $incrementing = false;

    public function gedung()
    {
        return $this->belongsTo(Gedung::class, 'gedung_id');
    }

    public function table()
    {
        return $this->belongsTo(Table::class, 'table_id');
    }

    public function customer()
    {
        return $this->belongsTo(User::class, 'customer_id', 'id');
    }

    public function kurir()
    {
        return $this->belongsTo(User::class, 'kurir_id', 'id');
    }

    public function waiter()
    {
        return $this->belongsTo(User::class, 'waiter_id');
    }
    public function detail_transaction()
    {
        return $this->hasMany(DetailTransaction::class, 'transaction_id', 'id'); // Make sure the foreign key is specified
    }

    public function detailTransaction()
    {
        return $this->hasMany(DetailTransaction::class, 'transaction_id', 'id'); // Make sure the foreign key is specified
    }

    public function details()
    {
        return $this->hasMany(DetailTransaction::class, 'transaction_id', 'id');
    }

    public function getCreatedAtAttribute($value)
    {
        return Carbon::parse($value)->format('Y-m-d H:i:s');
    }

    public function getUpdatedAtAttribute($value)
    {
        return Carbon::parse($value)->format('Y-m-d H:i:s');
    }

    public function peminjaman()
    {
        return $this->hasOne(Peminjaman::class, 'transaction_id', 'id');
    }

    public function discount_transaction()
    {
        return $this->hasOne(DiscountTransaction::class, 'transaction_id', 'id');
    }
}
