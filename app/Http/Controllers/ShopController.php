<?php

namespace App\Http\Controllers;

use App\Models\Shop;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function Shops(Request $request){
        $shops = Shop::all();
         $shopId = $request->query('shopId');
    if($request->has('shopId')){
         $shop = Shop::find($shopId);
         
    }
   else{
     $shop = Shop::find(1);
     
   }
    if($request->ajax()){
           
           return response()->json($shop);
        }
    return view('layouts.contact.index', compact('shops','shop'));
    }
    public function sendMessage(Request $request){

            
    }
}
