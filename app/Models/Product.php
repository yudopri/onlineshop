<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    //
    protected $fillable = [
        'name',
        'slug',
        'type',
        'main_image',
        'short_description',
        'description',
    ];
    public function detail()
{
    return $this->hasOne(DetailProduct::class);
}

public function suppliers()
{
    return $this->belongsToMany(Supplier::class);
}

public function clients()
{
    return $this->belongsToMany(Client::class);
}
public function images()
{
    return $this->hasMany(ProductImage::class);
}

public function primaryImage()
{
    return $this->hasOne(ProductImage::class)->where('is_primary', true);
}


}
