<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    //
    protected $fillable = [
        'name',
        'company',
        'location',
        'phone',
    ];
    public function products()
{
    return $this->belongsToMany(Product::class);
}

}
