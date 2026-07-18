<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Asistente extends Model
{
    protected $fillable = ['nombre', 'telefono', 'email'];

    public function eventos() {
    return $this->belongsToMany(Evento::class);
}

}
