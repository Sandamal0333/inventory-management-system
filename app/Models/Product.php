<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    //
    protected $fillable = [
    'name',
    'price',
    'quantity',
    'description',
];

public function stockLogs()
{
    return $this->hasMany(StockLog::class);
}

}
