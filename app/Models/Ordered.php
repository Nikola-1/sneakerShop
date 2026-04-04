<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ordered extends Model
{
    //

    protected $table = "orders_ordered";
    protected $fillable = ["sneaker_id","order_id","amount",'size'];
    
      public function order()
    {
        return $this->belongsTo(order::class, 'order_id', 'id');
    }

    public function sneaker()
    {
        return $this->belongsTo(Sneaker::class, 'sneaker_id', 'id');
    }
}
