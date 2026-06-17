<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Resena extends Model
{
    use HasFactory;

    protected $table = 'resenas';

    protected $fillable = [
        'user_id',
        'perfume_id',
        'calificacion',
        'comentario',
        'duracion',
        'proyeccion',
    ];

 
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }


    public function perfume()
    {
        return $this->belongsTo(Perfume::class, 'perfume_id');
    }
}
