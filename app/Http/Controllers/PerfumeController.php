<?php

namespace App\Http\Controllers;

use App\Models\Perfume;
use App\Models\Marca;
use App\Models\Categoria;
use Illuminate\Http\Request;

class PerfumeController extends Controller
{

    public function index(Request $request)
    {
        $marcas = Marca::orderBy('nombre')->get();
        $categorias = Categoria::orderBy('nombre')->get();

        $filters = $request->only(['search', 'marca', 'categoria']);

        $perfumes = Perfume::filter($filters)
            ->with(['marca', 'categoria', 'resenas'])
            ->get();

        return view('perfumes.catalogo', [
            'perfumes' => $perfumes,
            'marcas' => $marcas,
            'categorias' => $categorias,
            'currentSearch' => $request->query('search', ''),
            'currentMarca' => $request->query('marca', 'all'),
            'currentCategoria' => $request->query('categoria', 'all'),
        ]);
    }


    public function show(Perfume $perfume)
    {
        $perfume->load(['marca', 'categoria']);

        $userReview = null;
        if (auth()->check()) {
            $userReview = $perfume->resenas()
                ->where('user_id', auth()->id())
                ->first();
        }

        $otherReviewsQuery = $perfume->resenas();
        if ($userReview) {
            $otherReviewsQuery->where('id', '!=', $userReview->id);
        }
        $otherReviews = $otherReviewsQuery->with('user')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('perfumes.detalle', [
            'perfume' => $perfume,
            'userReview' => $userReview,
            'otherReviews' => $otherReviews,
        ]);
    }
}
