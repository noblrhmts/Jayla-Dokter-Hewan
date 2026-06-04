<?php

namespace App\Http\Controllers;

use App\Models\Procedure;
use App\Models\GenerateProcedure; // Menggunakan nama Model baru
use App\Models\product;
use App\Models\Animal;
use App\Models\Client; // Menggunakan nama Model Client
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class GenerateProcedureController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        if(Auth::check()){
            $procedures = Procedure::all();
            
            // Disesuaikan dengan nama tabel dan field yang baru
            $generate_procedures = DB::table('generates_procedures as gp') // Tambah huruf 's'
            ->join('Procedures', 'Procedures.id', '=', 'gp.procedure_id')
            ->join('clients', 'clients.id', '=', 'gp.client_id') // Ubah gp.client_id menjadi gp.client_id
            ->join('animals', 'animals.id', '=', 'gp.animal_id')
            ->select('gp.id', 'clients.name', 'clients.trade_name', 'animals.animal_name', 'animals.chip', 'procedures.procedure_name', 'gp.pcd_value', 'gp.pcd_description')
            ->get();
            
            $clients = Client::all();
            $products = product::all();
            $animais = Animal::all();
            $product_proced = DB::table('products_procedures as pp')
            ->join('products', 'products.id', '=', 'pp.product_id')
            ->join('Procedures', 'Procedures.id', '=', 'pp.procedure_id')
            ->select('*')
            ->get();
            $products = json_encode($products, true);
            
            return view('dashboard.dash-generateprocedure', compact('procedures', 'animais', 'clients', 'products','product_proced','generate_procedures'));
         }
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $gerapcd = new GenerateProcedure();

        $product_proced = DB::table('products_procedures as pp')
            ->join('products', 'products.id', '=', 'pp.product_id')
            ->join('Procedures', 'Procedures.id', '=', 'pp.procedure_id')
            ->where('pp.procedure_id', $request->input('Procedure'))
            ->select('*')
            ->get();
            
        foreach($product_proced as $p){
            if($p->product_quantity < $p->quantity){
                return redirect(route('generate-procedures.index'))->with('error','Stok produk '. $p->product_nome.' tidak mencukupi!');
            }
            else{
                $calculo = $p->product_quantity - $p->quantity;
                $product_att = DB::table('products')->where('id', $p->product_id)->update(['product_quantity' => $calculo]);
            }
        }
        $gerapcd->procedure_id = $request->input('Procedure');
        $gerapcd->pcd_value = $request->input('Procedure_valor');
        $gerapcd->pcd_description = $request->input('pcd_description');
        $gerapcd->client_id = $request->input('cliente'); // Ubah ke client_id
        $gerapcd->animal_id = $request->input('animal');

        $gerapcd->save();

        return redirect(route('generate-procedures.index'));
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $ProcedureId = GenerateProcedure::find($id);
        if(!$ProcedureId){
            return redirect(route('generate-procedures.index'))->with('error','Prosedur tidak ditemukan');
        }

        return view('dashboard.dash-generateprocedureEdit', compact('ProcedureId'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $ProcedureId = Procedure::find($id);
        dd($ProcedureId);
        return view('dashboard.dash-generateprocedureEdit', compact('ProcedureId'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
       $procedures = GenerateProcedure::find($id);

        $procedures->delete();
        return redirect(route('generate-procedures.index'));
    }
}
