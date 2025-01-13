<?php

namespace App\Models;

use App\Traits\Uuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    use HasFactory, Uuids;
    // protected $fillable = [
    //     'name',
    //     'status',
    //     'price',
    //     'category',
    //     'type',
    //     'picture'
    // ];

    protected $guarded = [];

    public function DetailTransaksi()
    {
        return $this->hasOne(DetailTransaction::class, 'id', 'id_menu');
    }
}
