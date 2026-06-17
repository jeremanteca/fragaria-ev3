<?php

namespace App\Http\Controllers;

use App\Models\Perfume;
use App\Models\Resena;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class ResenaController extends Controller
{
    /**
     * Store a newly created review in storage.
     */
    public function store(Request $request, Perfume $perfume)
    {
        $request->validate([
            'calificacion' => ['required', 'integer', 'min:1', 'max:5'],
            'comentario' => ['required', 'string', 'max:1000'],
            'duracion' => ['required', 'integer', 'min:1', 'max:24'],
            'proyeccion' => ['required', 'string', 'in:Leve,Moderado,Intenso'],
        ]);

        // Ensure user hasn't already reviewed this perfume
        $alreadyReviewed = Resena::where('user_id', auth()->id())
            ->where('perfume_id', $perfume->id)
            ->exists();

        if ($alreadyReviewed) {
            return redirect()->back()->withErrors(['review' => 'Solo puedes escribir una reseña por perfume.']);
        }

        Resena::create([
            'user_id' => auth()->id(),
            'perfume_id' => $perfume->id,
            'calificacion' => $request->calificacion,
            'comentario' => $request->comentario,
            'duracion' => $request->duracion,
            'proyeccion' => $request->proyeccion,
        ]);

        return redirect()->back()->with('success', '¡Reseña publicada con éxito!');
    }

    /**
     * Update the specified review in storage.
     */
    public function update(Request $request, Resena $resena)
    {
        Gate::authorize('update', $resena);

        $request->validate([
            'calificacion' => ['required', 'integer', 'min:1', 'max:5'],
            'comentario' => ['required', 'string', 'max:1000'],
            'duracion' => ['required', 'integer', 'min:1', 'max:24'],
            'proyeccion' => ['required', 'string', 'in:Leve,Moderado,Intenso'],
        ]);

        $resena->update($request->only(['calificacion', 'comentario', 'duracion', 'proyeccion']));

        return redirect()->back()->with('success', 'Reseña actualizada con éxito.');
    }

    /**
     * Remove the specified review from storage.
     */
    public function destroy(Resena $resena)
    {
        Gate::authorize('delete', $resena);

        $resena->delete();

        return redirect()->back()->with('success', 'Reseña eliminada.');
    }
}
