<?php

namespace App\Http\Controllers;

use App\Models\GeraProcedimento;
use Illuminate\Http\Request;
use App\Models\Product;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use PDF;

class PdfController extends Controller
{
          /**
      * Create a new controller instance.
      *
      * @return void
      */

      /**
     * Show the form for generating the specified page.
     *
     * @param  \App\Models\Product  $product
     * @param int $type
     * @return \Illuminate\Http\Response
     */
      public function generate($type){

        date_default_timezone_set('America/Sao_Paulo');
        setlocale(LC_ALL, 'pt_BR.utf-8', 'ptb', 'pt_BR', 'portuguese-brazil', 'portuguese-brazilian', 'bra', 'brazil', 'br');
        setlocale(LC_TIME, 'pt_BR.utf-8', 'ptb', 'pt_BR', 'portuguese-brazil', 'portuguese-brazilian', 'bra', 'brazil', 'br');

          if(Auth::check()){

              if($type==1){

                $products = Product::all();

                $pdf = PDF::loadView('reports/reportProduct', compact('products'));

                return $pdf->setPaper('a4', 'landscape')->stream('ProductReport.pdf');

            }
            if($type==2){
                Carbon::setLocale('pt');

                $generates_procedures = DB::table('generates_procedures as gp')->join('procedures', 'procedures.id', '=', 'gp.procedure_id')
                ->join('clients', 'clients.id', '=', 'gp.client_id')
                ->join('animals', 'animals.id', '=', 'gp.animal_id')
                ->select('gp.id', 'clients.name', 'clients.id as id_cli', 'clients.trade_name', 'animals.animal_name', 'animals.chip', 'procedures.procedure_name', 'gp.pcd_value', 'gp.pcd_description')->whereMonth('gp.created_at', '=', Carbon::today()->month)->orderBy('clients.id')->get();

                $mes =  Carbon::today()->getTranslatedMonthName();



                $pcd_sum = DB::table('generates_procedures as gp')->join('procedures', 'procedures.id', '=', 'gp.procedure_id')->join('clients', 'clients.id', '=', 'gp.client_id')->join('animals', 'animals.id', '=', 'gp.animal_id')
                ->select(DB::raw('sum(  gp.pcd_value ) as valor ,clients.id, clients.name, clients.trade_name, animals.animal_name'))->groupBy('clients.name','clients.trade_name', 'clients.id','animals.animal_name')->get();


                $pdf = PDF::loadView('reports/reportPcdMesClient', compact('generates_procedures','mes', 'pcd_sum'));

                return $pdf->setPaper('a4', 'landscape')->stream('ProcedPerMonthReport.pdf');

            }
        }
      }
}
