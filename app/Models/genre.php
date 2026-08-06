<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class genre extends Model
{
    protected $fillable = ['nama_genre', 'slug'];
     public $timestamps = true;
     
    public function film()
    {
        return $this->hasOne(film::class);
    }
}
