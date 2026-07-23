<?php

namespace App\Models;

use Database\Factories\AsistenteFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/** @use HasFactory<AsistenteFactory> */
class Asistente extends Model
{
    use HasFactory;

    protected $fillable = ['nombre', 'telefono', 'email'];

    public function eventos() {
    return $this->belongsToMany(Evento::class);
}

}
