<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Perfume extends Model
{
    use HasFactory;

    protected $table = 'perfumes';

    protected $fillable = [
        'nombre',
        'descripcion',
        'imagen',
        'marca_id',
        'categoria_id',
    ];

    /**
     * Get the brand of the perfume.
     */
    public function marca()
    {
        return $this->belongsTo(Marca::class, 'marca_id');
    }

    /**
     * Get the olfactory category of the perfume.
     */
    public function categoria()
    {
        return $this->belongsTo(Categoria::class, 'categoria_id');
    }

    /**
     * Get the reviews for the perfume.
     */
    public function resenas()
    {
        return $this->hasMany(Resena::class, 'perfume_id');
    }

    /**
     * Accessor for dynamic calificacion average.
     */
    public function getCalificacionAttribute()
    {
        $avg = $this->resenas()->avg('calificacion');
        return $avg ? round($avg, 1) : 0;
    }

    /**
     * Accessor for dynamic duracion average.
     */
    public function getDuracionAttribute()
    {
        $avg = $this->resenas()->avg('duracion');
        return $avg ? round($avg, 1) : 0;
    }

    /**
     * Accessor for dynamic proyeccion average.
     */
    public function getProyeccionAttribute()
    {
        $reviews = $this->resenas;
        if ($reviews->isEmpty()) {
            return 'N/A';
        }

        $mapping = ['Leve' => 1, 'Moderado' => 2, 'Intenso' => 3];
        $reverseMapping = [1 => 'Leve', 2 => 'Moderado', 3 => 'Intenso'];

        $sum = 0;
        $count = 0;
        foreach ($reviews as $review) {
            $proj = $review->proyeccion;
            if (isset($mapping[$proj])) {
                $sum += $mapping[$proj];
                $count++;
            }
        }

        if ($count === 0) {
            return 'N/A';
        }

        $avg = round($sum / $count);
        return $reverseMapping[(int)$avg] ?? 'N/A';
    }

    /**
     * Scope to filter perfumes by brand, category, and search query.
     */
    public function scopeFilter($query, array $filters)
    {
        $query->when($filters['search'] ?? null, function ($query, $search) {
            $query->where('nombre', 'like', '%' . $search . '%');
        });

        $query->when($filters['marca'] ?? null, function ($query, $marca) {
            if ($marca !== 'all' && $marca !== '') {
                $query->where('marca_id', $marca);
            }
        });

        $query->when($filters['categoria'] ?? null, function ($query, $categoria) {
            if ($categoria !== 'all' && $categoria !== '') {
                $query->where('categoria_id', $categoria);
            }
        });
    }
}
