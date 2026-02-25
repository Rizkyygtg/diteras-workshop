<?php

namespace App\Models;

use App\Traits\Uuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class DetailTransaction extends Model
{
    use HasFactory, Uuids;


    protected $table = 'detail_transaction';

    // protected $fillable = [
    //     'id',
    //     'transaction_id',
    //     'menu_id',
    //     'sub_total',
    //     'status',
    //     'additional_qty',
    //     'qty'
    // ];

    protected $guarded = [];


    public function transaction()
    {
        return $this->belongsTo(Transaction::class, 'transaction_id', 'id'); // Make sure the foreign key is specified
    }

    public function menu()
    {
        return $this->belongsTo(Menu::class, 'menu_id', 'id'); // Make sure the foreign key is specified
    }

    public function detailCatatanMenu()
    {
        return $this->hasMany(DetailCatatanMenu::class, 'detail_transaction_id', 'id');
    }

    public function getCreatedAtAttribute($value)
    {
        return Carbon::parse($value)->format('Y-m-d H:i:s');
    }

    public function getUpdatedAtAttribute($value)
    {
        return Carbon::parse($value)->format('Y-m-d H:i:s');
    }
}
