<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request; // Menggunakan Request standar agar tidak terblokir validasi lama
use App\Models\Animal;
use App\Services\AnimalService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class AnimalController extends Controller
{
      private $model;
      private $service;

      public function __construct(Animal $animal)
      {
        $this->model = $animal;
        $this->service = new AnimalService($this->model);
      }

     public function index(): View
     {
        $animals = $this->service->getAll();
        return view('dashboard.dash-animal', compact('animals'));
     }

     public function create()
     {
         //
     }

     public function store(Request $request): RedirectResponse
     {
        try{
            // Menangkap semua data inputan form berbahasa Inggris
            $data = $request->all();
            $this->service->create($data);

        } catch (\Exception $e){
            // Jika ada error dari Service/Database, tampilkan pesan error
            return redirect()->back()->with('error', 'Gagal menyimpan: ' . $e->getMessage());
        }

         return redirect(route('animals.index'));
     }

     public function edit($id): View
     {
         $animalId = $this->service->find($id);
         return view('dashboard.dash-animalEdit', compact('animalId'));
     }

     public function update(Request $request, $id): RedirectResponse
     {
        try{
            $data = $request->all();
            $this->service->update($id, $data);

        }catch(\Exception $e){
            return redirect()->back()->with('error', 'Gagal mengupdate: ' . $e->getMessage());
        }

         return redirect(route('animals.index'));
     }

     public function destroy($id): RedirectResponse
     {
         try{
            $this->service->delete($id);
         }catch(\Exception $e){
            return redirect()->back()->with('error', 'Gagal menghapus: ' . $e->getMessage());
        }
         return redirect(route('animals.index'));
     }
}
