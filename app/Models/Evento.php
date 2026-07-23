<?php

namespace App\Models;

use Database\Factories\EventoFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/** @use HasFactory<EventoFactory> */
class Evento extends Model
{
    use HasFactory;

    protected $fillable = ['titulo', 'descripcion', 'fecha_hora', 'lugar'];


    
    public function ponentes() {
    return $this->belongsToMany(Ponente::class);
}

public function asistentes() {
    return $this->belongsToMany(Asistente::class);
}
}
