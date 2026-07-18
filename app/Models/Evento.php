<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Evento extends Model
{
    protected $fillable = ['titulo', 'descripcion', 'fecha_hora', 'lugar'];


    
    public function ponentes() {
    return $this->belongsToMany(Ponente::class);
}

public function asistentes() {
    return $this->belongsToMany(Asistente::class);
}
}
