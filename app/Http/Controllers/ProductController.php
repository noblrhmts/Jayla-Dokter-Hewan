<?php

namespace App\Http\Controllers;

use App\Models\Product; // Menggunakan nama Model Product
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
      public function index()
      {
          if(Auth::check()){
             $products = Product::all(); // Variabel diubah menjadi $products
             $low_stock = [];
             foreach($products as $p){
                 // Menggunakan nama kolom asli dari database
                 if(($p->product_quantity)<=3){
                    $low_stock[] = [
                        'id'=> $p->id,
                        'nome' => $p->product_name,
                        'quantidade' =>$p->product_quantity
                    ];
                 };
             }
             
             // View diubah menjadi dash-product
             return view('dashboard.dash-product', compact('products'))->with('json',$low_stock);
          }
      }

    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        $product = new Product();
        $product->product_name = $request->input('product_name');
        $product->product_value = $request->input('product_value');
        $product->product_description = $request->input('product_description');
        $product->product_quantity = $request->input('product_quantity');

        $product->save();

        return redirect(route('products.index')); // Route diubah ke products
    }

    public function show(Product $product)
    {
        //
    }

    public function edit($id)
    {
        if(Auth::check()){
            $productId = Product::find($id); // Variabel diubah menjadi $productId
            return view('dashboard.dash-productEdit', compact('productId'));
        }
    }

    public function update(Request $request, $id)
    {
        $product = Product::find($id);
        $product->product_name = $request->input('product_name');
        $product->product_value = $request->input('product_value');
        $product->product_description = $request->input('product_description');
        $product->product_quantity = $request->input('product_quantity');

        $product->save();
        return redirect(route('products.index'));
    }

    public function destroy($id)
    {
        $product = Product::find($id);

        try{
            $product->delete();
        }catch(\Exception $e){
            if( $e->errorInfo[1] == 1451){
                // Terjemahan pesan error jika produk sedang dipakai di prosedur lain
                $e->errorInfo[2] = 'Terdapat prosedur yang menggunakan produk ini!';
                return redirect(route('products.index'))->withErrors(['message1'=>$e->errorInfo[2]]);
            }
        }
        return redirect(route('products.index'));
    }
}
