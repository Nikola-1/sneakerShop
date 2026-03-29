<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    //

    protected $fillable = ['address','location','email','totalPrice','user_id'];

    public function Users(){
        return $this->belongsTo(User::class,'user_id','id');
    }
    public function items()
{
        return $this->hasMany(Ordered::class, 'order_id', 'id');
}

}
