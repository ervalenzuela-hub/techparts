<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\product; 
use Illuminate\Support\Str; 

class productcontroller extends Controller
{
    public function index(){ 
        return view('home'); 
        }  

    public function manage_product(Request $request){
        $search = $request->input('search'); // get the search query
            $products = Product::query()
            ->when($search, function ($query, $search) {
            return $query->where('name', 'like', "%{$search}%");
            })
            ->orderBy('created_at', 'desc')
            ->get();
        return view('products', compact('products', 'search'));
    }

   public function product_create(){ 
        $newProductId =$this->generateproductid(); 
        return view('add_product', compact('newProductId')); 
 
    } 

    public function product_save(Request $request){ 
 
        // Validate input 
        $request->validate([ 
            'product_id'=>'required|string|max:15', 
            'name'=>'required|string|max:255', 
            'cat'=>'required|string|max:255', 
            'qty'=>'required|integer|min:0', 
            'price'=>'required|numeric|min:0', 
            'picture_id'=>'required|image|mimes:jpeg,png,jpg|max:2048' 
        ]); 
 
         $fileName = null; 
         if($request->hasFile('picture_id')){ 
            $file = $request->file('picture_id'); 
            $fileName = time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension(); 
            $filePath = 'product_image/' . $fileName; 
            $file->storeAs('product_image',$fileName,'public');  
        } 
 
        Product::create([ 
            'product_id'=>$request->product_id, 
            'name'=>$request->name, 
            'cat'=>$request->cat, 
            'qty'=>$request->qty, 
            'price'=>$request->price, 
            'picture_id'=>$filePath, 
        ]); 
 
        return redirect()->route('product.create')->with('success','product addedd successfuly'); 
    }

    private function generateproductid() { 
     
        $latestProduct = Product::orderBy('created_at','desc')->first(); 
 
        if(!$latestProduct){ 
            return 'PROD001'; 
        } 
 
        $latestNumber = intval(substr($latestProduct->product_id,4)); 
        $nextIdNumber = $latestNumber + 1; 
 
        return 'PROD' . str_pad($nextIdNumber,3,'0',STR_PAD_LEFT); 
   }
   public function product_edit($product_id){
        $product = Product::where('product_id', $product_id)->firstOrFail();
        return view('edit_product', compact('product'));
}
}