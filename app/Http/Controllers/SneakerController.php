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
        $categories = $request->input('categories');

    if ($categories !== null && !is_array($categories)) {
        $categories = [$categories];
    }
    $brands = $request->input('brands');
    if ($brands !== null && !is_array($brands)) {
        $brands = [$brands];
    }
        $validated = validator([
        'sort' => $request->sort,
        'categories' => $categories,
        'brands' => $brands,
        'search' => $request->search,
        'price' => $request->price,
        'page' => $request->page,
    ], [
        'sort' => 'nullable|in:price_low_high,price_high_low',
        'categories' => 'nullable|array',
        'categories.*' => 'integer|exists:categories,id',
        'brands' => 'nullable|array',
        'brands.*' => 'integer|exists:brands,id',
        'search' => 'nullable|string|max:100',
        'price' => 'nullable|numeric|min:0|max:1000000',
        'page' => 'nullable|integer|min:1',
    ])->validate();
        $query = Sneaker::with('category','price','brand','sizes') -> join('prices', 'sneakers.price_id','=','prices.id')
        ->select('sneakers.*','prices.price as price_value');
       
        if(!empty($validated['sort'])){
            if($validated['sort']==='price_low_high'){
                $query->orderBy('price_value','asc');
            }
            elseif ($validated['sort']==='price_high_low'){
                $query->orderBy('price_value','desc');
            }
        }
         if(!empty($validated['categories'])){
                
                    $query->whereIn('sneakers.category_id',$validated['categories']);
            
        }
        if(!empty($validated['brands'])){
            $query->whereIn('sneakers.brand_id',$request->brands);
        }
        if(!empty($validated['search'])){
            $query->where('sneakers.Name','like','%'.$request->search. '%');
        }
        if(!empty($validated['price'])){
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
            'total' => $total,
        ]);
    }
       
        return view('layouts.products.index',compact('sneakers','categories','brands'));
    }
}
