<?php

namespace App\Http\Controllers;

use App\Models\Procedure; // Menggunakan nama Model Procedure
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ProcedureController extends Controller
{
    public function index()
    {
        if(Auth::check()){
            $procedures = Procedure::all();
            $products = Product::all();
            
            $produto_proced = DB::table('products_procedures as pp')
            ->join('products', 'products.id', '=', 'pp.product_id')
            ->join('procedures', 'procedures.id', '=', 'pp.procedure_id') // Tabel 'procedures', kolom 'procedure_id'
            ->select('*')
            ->get();
            
            $products = json_encode($products, true);
            return view('dashboard.dash-procedure', compact('procedures', 'products','produto_proced'));
         }
    }

    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        $procedure = new Procedure();
        $select = $request->input('select');
        $qtd = $request->input('qtd');

        if(!$select || !$qtd){
            return redirect(route('procedures.index'))->with('error','Tidak ada produk yang dimasukkan!!!');
        }
        function array_has_dupes($array) {
            return count($array) !== count(array_unique($array));
         }
        if(array_has_dupes($select)){
            return redirect(route('procedures.index'))->with('error','Tidak dapat menyimpan, satu atau lebih produk duplikat!!!');
        }
        
        $procedure->procedure_name = $request->input('procedure_name');
        $procedure->procedure_value = $request->input('procedure_value');
        $procedure->procedure_description = $request->input('procedure_description');
        $ldate = date('Y-m-d H:i:s');
        $procedure->save();

        if($select){
            foreach($select as $key=>$a) {
                DB::table('products_procedures')->insert([
                    'product_id' => $a,
                    'procedure_id' => $procedure->id, // Kolom DB tetap
                    'quantity' => $qtd[$key],
                    'created_at' => $ldate,
                    'updated_at' => $ldate
                ]);
            }
        }

        return redirect(route('procedures.index'));
    }

    public function show(Procedure $procedure)
    {
        //
    }

    public function edit($id)
    {
        if(Auth::check()){
            $procedureId = Procedure::find($id);
            $products = Product::all();
            $productsJson = json_encode($products, true);
            
            $prod_proced = DB::table('products_procedures as pp')
            ->join('products', 'products.id', '=', 'pp.product_id')
            ->where('procedure_id', $procedureId->id)->get();

            return view('dashboard.dash-procedureEdit', compact('products','productsJson', 'procedureId','prod_proced'));
        }
    }

    public function update(Request $request, $id)
    {
        $procedure = Procedure::find($id);
        $select = $request->input('select');
        $qtd = $request->input('qtd');

        if(!$select || !$qtd){
            return redirect(route('procedures.edit', $id))->with('error','Tidak ada produk yang dimasukkan!!!');
        }
        function array_has_dupe($array) {
            return count($array) !== count(array_unique($array));
         }
        if(array_has_dupe($select)){
            return redirect(route('procedures.edit', $id))->with('error','Tidak dapat menyimpan, satu atau lebih produk duplikat!!!');
        }
        
        $procedure->procedure_name = $request->input('procedure_name');
        $procedure->procedure_value = $request->input('procedure_value');
        $procedure->procedure_description = $request->input('procedure_description');
        $ldate = date('Y-m-d H:i:s');
        $procedure->save();
        
        DB::table('products_procedures')->where('procedure_id', '=', $id)->delete();
        
        foreach($select as $key=>$a) {
            DB::table('products_procedures')->insert([
                'product_id' => $a,
                'procedure_id' => $procedure->id,
                'quantity' => $qtd[$key],
                'created_at' => $ldate,
                'updated_at' => $ldate
            ]);
        }

        return redirect(route('procedures.index'));
    }

    public function destroy($id)
    {
        $procedure = Procedure::find($id);
        DB::table('products_procedures')->where('procedure_id', '=', $id)->delete();
        $procedure->delete();
        return redirect(route('procedures.index'));
    }
}
