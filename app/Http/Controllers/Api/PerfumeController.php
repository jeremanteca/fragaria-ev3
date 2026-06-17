<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Perfume;
use Illuminate\Http\Request;

class PerfumeController extends Controller
{
    /**
     * List all perfumes with optional search filter.
     */
    public function index(Request $request)
    {
        $search = $request->query('search', '');

        $perfumes = Perfume::when($search, function ($query, $search) {
                return $query->where('nombre', 'like', '%' . $search . '%');
            })
            ->with(['marca', 'categoria', 'resenas'])
            ->get();

        $response = $perfumes->map(function ($perfume) {
            return [
                'nombre' => $perfume->nombre,
                'descripcion' => $perfume->descripcion,
                'marca' => $perfume->marca->nombre,
                'familia olfativa' => $perfume->categoria->nombre,
                'duracion' => $perfume->duracion,
                'proyeccion' => $perfume->proyeccion,
            ];
        });

        return response()->json($response);
    }
}
