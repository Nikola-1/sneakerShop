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
use Illuminate\Support\Facades\DB;
use App\Models\Price;
use Illuminate\Support\Str;

class AdminController extends Controller
{
  

  public function index(Request $request)
    {
           
          
            if($request->ajax()){
             
                  $config = json_decode($request->config,true);
                  $columns = array_keys($config);
                   switch($request->table){
                case 1:
               $filteredColumns = array_filter($columns, fn($col) => !in_array($col, ['brand_id', 'category_id', 'price_id']));

                $filteredColumns = collect($filteredColumns)->map(function ($col) {
                    return 'sneakers.' . $col;
                })->toArray();

                $data = Sneaker::join('brands', 'sneakers.brand_id', '=', 'brands.id')
                    ->join('categories', 'sneakers.category_id', '=', 'categories.id')
                    ->join('prices', 'sneakers.price_id', '=', 'prices.id')
                    ->select(array_merge($filteredColumns, [
                        'brands.Name as brand_id',
                        'categories.Name as category_id',
                        'prices.price as price_id',
                        'sneakers.brand_id as sneaker_brand',
                         'sneakers.category_id as sneaker_category'
                    ]))
                    ->get();
                break;
                case 2: $data= Category::select($columns)->get();
                break;
                case 3: $data= Brand::select($columns)->get();
                break;
                case 4: $data= Shop::select($columns)->get();
                break;
                case 5:
    $prefixedColumns = collect($columns)->map(function ($col) {
        return 'orders.' . $col;
    })->toArray();

    $data = Order::join('users', 'orders.user_id', '=', 'users.id')
        ->select(array_merge($prefixedColumns, [
            'users.name as user_id'
        ]))
        ->get();
        
    break;
                break;
                case 6: $data= User::select($columns)->get();
                break;
                case 7: $data= Message::select($columns)->get();
                break;
                default: $data= Sneaker::select($columns)->get();
                break;
                   }
                 return response()->json([
            'data' => $data,
            
        ]);
       }
            
        
        
        return view('layouts.admin.index');
            
    }
   

public function addToTable(Request $request)
{
    $models = [
        1 => \App\Models\Sneaker::class,
        2 => \App\Models\Category::class,
        3 => \App\Models\Brand::class,
        4 => \App\Models\Shop::class,
        5 => \App\Models\Order::class,
        6 => \App\Models\User::class,
    ];

    $message = [
        1 => $request->Name." Added to table",
        2 => $request->Name." Added to table",
        3 => $request->Name." Added to table",
        4 => $request->address." Added to table",
        5 => "Order Added to table",
        6 => $request->name." Added to table",
    ];

    if (!isset($models[$request->table])) {
        return response()->json(['error' => 'Invalid table'], 400);
    }

    $modelClass = $models[$request->table];
    $config = json_decode($request->config, true);
    $data = $request->only(array_keys($config));
    unset($data['id']);

    DB::beginTransaction();

    try {

        
        if ($request->table == 1) {

            
            $price = Price::create([
                'price' => $request->price_id,
                'old_price' => $request->old_price ?? null
            ]);

            
            $data['price_id'] = $price->id;

            
            unset($data['price']);
            unset($data['old_price']);
        }
                  if ($request->hasFile('image')) {
    $file = $request->file('image');

    $originalName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
    $extension = $file->getClientOriginalExtension();

    $cleanName = Str::slug($originalName);
    $fileName = time() . '_' . $cleanName . '.' . $extension;

    $file->move(public_path('assets/img'), $fileName);

    $data['image'] = $fileName;
}
        
        $query = $modelClass::create($data);

        DB::commit();

        return response()->json([
            'success' => true,
            'message' => $message[$request->table],
        ]);

    } catch (\Exception $e) {
        DB::rollBack();

        return response()->json([
            'success' => false,
            'error' => $e->getMessage()
        ], 500);
    }
}
    
    
   
   

public function DeleteRow(Request $request)
{
    $models = [
        1 => \App\Models\Sneaker::class,
        2 => \App\Models\Category::class,
        3 => \App\Models\Brand::class,
        4 => \App\Models\Shop::class,
        5 => \App\Models\Order::class,
        6 => \App\Models\User::class,
    ];

    if (!isset($models[$request->table])) {
        return response()->json(['error' => 'Invalid table'], 400);
    }

    if (!$request->id) {
        return response()->json(['error' => 'ID is required'], 400);
    }

    $modelClass = $models[$request->table];

    $row = $modelClass::find($request->id);

    if (!$row) {
        return response()->json(['error' => 'Row not found'], 404);
    }


    if (isset($row->image) && file_exists(public_path('assets/img/' . $row->image))) {
        unlink(public_path('assets/img/' . $row->image));
    }

    $row->delete();

    return response()->json([
        'success' => true,
        'message' => 'Deleted successfully'
    ]);
}
}