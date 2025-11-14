<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Galery extends Model
{
    protected $fillable = ['judul', 'position', 'status'];

    public function fotos()
    {
        return $this->hasMany(Foto::class);
    }
}
