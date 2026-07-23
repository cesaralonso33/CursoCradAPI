<?php

namespace App\Models;

use Database\Factories\PonenteFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/** @use HasFactory<PonenteFactory> */
class Ponente extends Model
{
    use HasFactory;

    protected $fillable = ['nombre', 'biografia', 'especialidad', 'email'];

    public function eventos() {
    return $this->belongsToMany(Evento::class);
}

}
