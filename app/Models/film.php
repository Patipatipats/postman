<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class film extends Model
{
     protected $fillable = ['judul', 'durasi' , 'rating' , 'deskripsi' 
                  , 'tahun_rilis' , 'poster' , 'id_genre' ,'sutradara'];
     public $timestamps = true;
     

     public function genre()
     {
         return $this->belongsTo(Genre::class, 'id_genre');
     }
}
