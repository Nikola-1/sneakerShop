<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Shop extends Model
{
    protected $fillable =['address','starting_time','ending_time','image','latitude','longitude'];
    
}
