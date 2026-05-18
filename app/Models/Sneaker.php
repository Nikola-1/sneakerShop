<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sneaker extends Model
{
    
    protected $fillable = ['Name','image','brand_id','category_id','price_id'];
    
    public function Sneaker(){
        return $this->hasOne(Category::class);
    }
    public function Category(){
        return $this->belongsTo(Category::class);
    }
    public function Price(){
        return $this->belongsTo(Price::class);
    }
    public function Brand(){
        return $this->belongsTo(Brand::class);
    }
    public function attributes(){
        return $this->belongsToMany(Attribute::class,'sneaker_attributes','sneaker_id','attribute_id');
    }
    
    public function Sizes(){
        return $this->belongsToMany(Size::class,'sneakers_sizes','sneaker_id','size_id');
    }
}
