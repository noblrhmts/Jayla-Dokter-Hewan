<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    // use HasFactory;
     
    // Mendefinisikan nama tabel baru secara eksplisit
    protected $table = 'products';

     /**
      * The attributes that are mass assignable.
      *
      * @var array
      */
     protected $fillable = [
        'product_name',        // Nama kolom tetap asli
        'product_value',       // Nama kolom tetap asli
        'product_description',   // Nama kolom tetap asli
        'product_quantity'   // Nama kolom tetap asli     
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
 }
 