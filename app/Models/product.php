<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class product extends Model
{
    protected $table ='products';
    protected $primaryKey = 'product_id';
    protected $fillable = [
        'User_id',
        'product_name',
        'product_id',
        'product_stock',
        'product_price',
    ];
}
