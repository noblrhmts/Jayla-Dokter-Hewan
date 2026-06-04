<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GenerateProcedure extends Model
{
   // use HasFactory;
     
     // Mendefinisikan nama tabel secara eksplisit
     protected $table = 'generates_procedures';

     /**
      * The attributes that are mass assignable.
      *
      * @var array
      */
      protected $fillable = [
        'product_id',
        'procedure_id',
        'client_id', // Kembalikan ke 'client_id' sesuai gambar database Anda
        'animal_id',
        'pcd_value',
        'pcd_description',
    ];

     /**
      * The attributes that should be cast to native types.
      *
      * @var array
      */
     protected $casts = [
         'updated_at' => 'datetime',
         'created_at' => 'datetime',
     ];

     public function animal()
     {
         return $this->belongsTo(Animal::class);
     }

     public function client() // Diubah menjadi client
     {
         return $this->belongsTo(Client::class);
     }

     public function procedure()
     {
         return $this->belongsTo(Procedure::class);
     }
}
