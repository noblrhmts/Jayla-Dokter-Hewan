<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Procedure extends Model
{
    // use HasFactory;
     
    // Mendefinisikan nama tabel baru secara eksplisit
    protected $table = 'procedures';

     /**
      * The attributes that are mass assignable.
      *
      * @var array
      */
     protected $fillable = [
        'procedure_name',
        'procedure_value',
        'procedure_description',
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

     public function produtos()
     {
         return $this->hasMany(Produto::class);
     }
 }
 