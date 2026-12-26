<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Product;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('category:id,name')->paginate(5);
        return response()->json($products);
    }
 public function store(Request $req){
    $req->validate([
        'name' => 'required|string|max:255',
        'description' => 'nullable|string',
        'price' => 'required|numeric',
        'category_id' => 'required|exists:categories,id',
        'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
    ]);

       if ($req->hasFile('image')) {
            $req['image'] = $req->file('image')->store('products', 'public');
        }
   $product =  Product::create($req->all());
    return response()->json([
        'message' => 'Product created successfully',
        'product' => $product
    ], 200);
 }


public function destroy(Product $product){
    if($product->image){
        // delete the image from storage
        Storage::disk('public')->delete($product->image);
    }
    $product->delete();

    return response()->json(['message' => 'Product deleted successfully'], 200);

}


}