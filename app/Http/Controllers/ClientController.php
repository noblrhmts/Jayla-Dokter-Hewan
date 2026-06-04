<?php

namespace App\Http\Controllers;

use App\Models\Client; // Pastikan nama Model Anda juga diubah menjadi 'Client'
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ClientController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        if(Auth::check()){
            // Variabel dan Model diubah menjadi 'clients' dan 'Client'
            $clients = Client::all();
            return view('dashboard.dash-client', compact('clients'));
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
        try{
            $client = new Client();
            $client->cpf = $request->input('cpf');
            $client->cnpj = $request->input('cnpj');
            $client->name = $request->input('name');
            $client->birth_date = $request->input('birth_date');
            $client->company_name = $request->input('company_name');
            $client->trade_name = $request->input('trade_name');
            $client->address = $request->input('address');

            $client->save();
        }
        catch(\Exception $e){
            // Rute diubah menjadi 'clients.index'
            return redirect(route('clients.index'))->with('error','Terjadi kesalahan: ' . $e->getMessage());
        }
        return redirect(route('clients.index'));
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Client  $client
     * @return \Illuminate\Http\Response
     */
    public function show(Client $client)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Client  $client
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $clientId = Client::find($id);
        return view('dashboard.dash-clientEdit', compact('clientId'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @param  \App\Models\Client  $client
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        try{
            $clientData = Client::find($id);

            $clientData->cpf = $request->input('cpf');
            $clientData->cnpj = $request->input('cnpj');
            $clientData->name = $request->input('name');
            $clientData->birth_date = $request->input('birth_date');
            $clientData->company_name = $request->input('company_name');
            $clientData->trade_name = $request->input('trade_name');
            $clientData->address = $request->input('address');

            $clientData->save();
        }
        catch(\Exception $e){
            return redirect(route('clients.index'))->with('error','Terjadi kesalahan: '. $e->getMessage());
        }
        return redirect(route('clients.index'));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Client  $client
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $clientData = Client::find($id);
        $clientData->delete();
        return redirect(route('clients.index'));
    }
}
