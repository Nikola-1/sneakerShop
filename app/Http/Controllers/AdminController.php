<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Message;
use App\Models\Order;
use App\Models\Shop;
use App\Models\Sneaker;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
  public function index(Request $request)
    {
        

        $data = null;

        switch ($request->table) {
            case 1:
                $data = Sneaker::with('category','price','brand')->get();
                break;
            case 2:
                $data = Category::all();
                break;
            case 3:
                $data = Brand::all();
                break;
            case 4:
                $data = Shop::all();
                break;
            case 5:
                $data = Order::with('items.sneaker','users')->get();
               
                break;
            case 6:
                $data = User::all();
                break;
                case 7:
                $data = Message::with('user','shop')->get();
                break;
            default:
                $data = collect();
                break;
        }
        
        
        if ($request->ajax()) {
            return response()->json(['data' => $data]);
        }
        
        return view('layouts.admin.index', compact('data'));
    }
}