<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailProduct extends Model
{
    //
    protected $fillable = [
        'product_id',
        'size',
        'thickness',
        'finish',
        'color',
    ];
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
