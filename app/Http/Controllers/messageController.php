<?php

namespace App\Http\Controllers;

use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class messageController extends Controller
{
   public function sendMessage( Request $request){
   
         $validated = $request->validate([
            'message' => 'required|string',
            'Shop' => 'required|integer|exists:shops,id',
        ]);
    
        Message::create([
            'message' => $validated['message'],
            'user_id' => Auth::id(),
            'shop_id' => $validated['Shop'],
        ]);

        return redirect()->back()->with('success', 'Poruka je uspesno dodata.');
   }
}
