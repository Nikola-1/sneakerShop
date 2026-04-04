<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Sneaker;
use Illuminate\Http\Request;

class SneakerController extends Controller
{
    //
    
    public function SneakersHome(){
        $sneakers = Sneaker::all()->take(8);
        $categories = Category::all();
        
        return view('layouts.home.index',compact('sneakers','categories'));
    }

    public function SneakerProduct(Request $request){
        $query = Sneaker::with('category','price','brand','attributes','sizes')->findOrFail($request->id);
        
        $sneaker= $query;
        if($request->ajax()){
           return response()->json(["data"=>$sneaker]);
        }
        return view('layouts.product.index',compact("sneaker"));
    }
    public function SneakersShop(Request $request){
        $query = Sneaker::with('category','price','brand','sizes') -> join('prices', 'sneakers.price_id','=','prices.id')
        ->select('sneakers.*','prices.price as price_value');
       
        if($request->has('sort')){
            if($request->sort == 'price_low_high'){
                $query->orderBy('price_value','asc');
            }
            elseif ($request->sort == "price_high_low"){
                $query->orderBy('price_value','desc');
            }
        }
         if($request->has('categories') && !empty($request->categories)){
                if(!is_Array($request->categories)){
                    
                    $query->whereIn('sneakers.category_id',[$request->categories]);
                }
                else{
                    $query->whereIn('sneakers.category_id',$request->categories);
                    
                }
            
        }
        if($request->has('brands') && !empty($request->brands)){
            $query->whereIn('sneakers.brand_id',$request->brands);
        }
        if($request->has('search') && $request->search != ""){
            $query->where('sneakers.Name','like','%'.$request->search. '%');
        }
        if($request->has('price')){
            $query->where('prices.price','<=',$request->price);
        }
        $categories = Category::all();
           $brands = Brand::all();
        
               $page = max((int)$request->get('page', 1), 1);
                $perPage = 6;
           
            $total = (clone $query)->count();
        
       $sneakers = $query
        ->skip(($page - 1) * $perPage)
        ->take($perPage)
        ->get();
          if($request->ajax()){
        return response()->json([
            'data' => $sneakers,
            'current_page' => $page,
            'last_page' => ceil($total / $perPage),
            'total' => $total
        ]);
    }
       
        return view('layouts.products.index',compact('sneakers','categories','brands'));
    }
}
