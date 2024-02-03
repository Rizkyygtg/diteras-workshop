<?php

namespace App\Models;

use App\Traits\Uuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetailTransaction extends Model
{
    use HasFactory, Uuids;


    protected $table = 'detail_transaction';

    protected $fillable = [
        'id',
        'transaction_id',
        'menu_id',
        'status',
        'qty'
    ];


    public function transaction()
    {
        return $this->belongsTo(Transaction::class, 'transaction_id');
    }

    public function menu(){
        return $this->belongsTo(Menu::class , "menu_id");
    }

}
