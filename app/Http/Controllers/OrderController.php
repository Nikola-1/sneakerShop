<?php

namespace App\Http\Controllers;

use App\Models\Order ;
use App\Models\Ordered;
use Exception;
use Illuminate\support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function order(Request $request){
        $products =$request->productsFromCart;
        DB::beginTransaction();
        try{
            $order = order::create([
            'user_id' => $request->UserId,
            'location' => $request->location,
            'address' => $request->address,
            'totalPrice' => $request->totalPrice,
            'email' => $request->email,
        ]);
        foreach($products as $product){
          
                $ordered_Item=Ordered::create([
                    'sneaker_id'=>$product['id'],
                    'order_id'=>$order->id,
                    'amount' => $product['amount'],
                    'size' => $product['size'],
                ]);
            
        }
        DB::commit();

          return response()->json([
            'message' => 'Porudžbina uspešno kreirana!',
            'order_id' => $order->id
        ], 201);
        }
        catch(\Exception $e){
            DB::rollBack();

        return response()->json([
            'message' => 'Greška prilikom kreiranja porudžbine',
            'error' => $e->getMessage()
        ], 500);
        }
         
        
    }
    public function OrderView(Request $request){
        $userId= Auth::id();
        $query = Order::with('items.sneaker','users')->where('user_id','=',$userId);
        $orders = $query->get();
        
        return view('layouts.User.index',compact('orders'));
        
    }
}
