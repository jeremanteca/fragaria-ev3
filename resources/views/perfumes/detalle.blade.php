<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $perfume->marca->nombre }} {{ $perfume->nombre }} - Fragaria</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,750&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans bg-gray-50 text-gray-900 antialiased min-h-screen">
    <div class="max-w-6xl mx-auto px-6 py-10">
        <!-- Back Button -->
        <div class="mb-6">
            <a href="{{ route('perfumes.index') }}" class="text-sm font-semibold text-gray-500 hover:text-gray-905 hover:text-gray-900 transition-colors flex items-center">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"></path></svg>
                Volver al catálogo
            </a>
        </div>

        @if(session('success'))
            <div class="mb-6 bg-green-50 border border-green-200 text-green-800 rounded-xl p-4 text-sm font-semibold">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="mb-6 bg-red-50 border border-red-200 text-red-800 rounded-xl p-4 text-sm">
                <ul class="list-disc pl-5 space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Perfume Detail Card -->
        <div class="bg-white rounded-3xl p-8 border border-gray-100 shadow-sm flex flex-col md:flex-row mb-8">
            <!-- Left: Image -->
            <div class="w-full md:w-80 h-80 flex-shrink-0 bg-gray-100 rounded-2xl overflow-hidden self-center border border-gray-100 mb-6 md:mb-0">
                @if($perfume->imagen)
                    <img src="{{ asset($perfume->imagen) }}" alt="{{ $perfume->nombre }}" class="w-full h-full object-cover">
                @else
                    <div class="w-full h-full flex items-center justify-center bg-gray-100 text-gray-400">
                        <svg class="w-16 h-16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path></svg>
                    </div>
                @endif
            </div>

            <!-- Right: Perfume Info -->
            <div class="flex-1 md:ml-8 flex flex-col justify-between">
                <div>
                    <h2 class="text-3xl font-extrabold text-gray-900 tracking-tight mb-1">
                        {{ $perfume->marca->nombre }} {{ $perfume->nombre }}
                    </h2>
                    <div class="text-sm text-gray-400 font-semibold mb-4">
                        {{ $perfume->marca->nombre }} • {{ $perfume->categoria->nombre }}
                    </div>

                    <p class="text-gray-650 text-gray-600 text-sm leading-relaxed mb-6">
                        {{ $perfume->descripcion }}
                    </p>
                </div>

                <!-- 2x2 Grid of averages -->
                <div class="grid grid-cols-2 gap-4">
                    <div class="bg-gray-50 border border-gray-100/50 p-4 rounded-xl">
                        <div class="text-xs text-gray-400 font-bold uppercase tracking-wider mb-1">Duración promedio</div>
                        <div class="text-lg font-bold text-gray-900">{{ $perfume->duracion }} horas</div>
                    </div>
                    <div class="bg-gray-50 border border-gray-100/50 p-4 rounded-xl">
                        <div class="text-xs text-gray-400 font-bold uppercase tracking-wider mb-1">Proyección</div>
                        <div class="text-lg font-bold text-gray-900">{{ $perfume->proyeccion }}</div>
                    </div>
                    <div class="bg-gray-50 border border-gray-100/50 p-4 rounded-xl">
                        <div class="text-xs text-gray-400 font-bold uppercase tracking-wider mb-1">Calificación</div>
                        <div class="text-lg font-bold text-gray-900 flex items-center">
                            <span>{{ $perfume->calificacion }} / 5</span>
                            <span class="text-yellow-400 ml-1.5">★</span>
                        </div>
                    </div>
                    <div class="bg-gray-50 border border-gray-100/50 p-4 rounded-xl">
                        <div class="text-xs text-gray-400 font-bold uppercase tracking-wider mb-1">Total reseñas</div>
                        <div class="text-lg font-bold text-gray-900">{{ $perfume->resenas->count() }} {{ $perfume->resenas->count() == 1 ? 'reseña' : 'reseñas' }}</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Review Section (User Review / Form) -->
        <section class="mb-8">
            @auth
                @if($userReview)
                    <!-- Dynamic review block with edit toggle -->
                    <div class="bg-white rounded-3xl p-8 border border-gray-900/10 shadow-sm">
                        <h3 class="text-xl font-bold text-gray-900 mb-6">Tu reseña</h3>
                        
                        <!-- Review Display Mode -->
                        <div id="review-display" class="space-y-4">
                            <div class="flex justify-between items-start">
                                <div>
                                    <div class="font-bold text-gray-950 text-base">@<span>{{ $userReview->user->nickname }}</span></div>
                                    <div class="text-xs text-gray-400 mt-0.5">{{ $userReview->created_at->format('d M Y') }}</div>
                                </div>
                                <div class="flex items-center text-yellow-400">
                                    @for($i = 1; $i <= 5; $i++)
                                        <svg class="w-5 h-5 {{ $i <= $userReview->calificacion ? 'text-yellow-400 fill-current' : 'text-gray-300' }}" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                        </svg>
                                    @endfor
                                </div>
                            </div>
                            
                            <p class="text-sm text-gray-750 text-gray-700 leading-relaxed pt-2">
                                {{ $userReview->comentario }}
                            </p>

                            <div class="text-xs text-gray-500 font-semibold pt-2">
                                Duración: <span class="text-gray-900">{{ $userReview->duracion }} horas</span>
                                <span class="mx-3 text-gray-300">|</span>
                                Proyección: <span class="text-gray-900">{{ $userReview->proyeccion }}</span>
                            </div>

                            <div class="flex space-x-3 pt-4 border-t border-gray-100">
                                <button onclick="toggleEditForm(true)" class="px-4 py-2 bg-gray-900 hover:bg-black text-white text-xs font-semibold rounded-lg transition-colors">
                                    Editar reseña
                                </button>
                                <form method="POST" action="{{ route('resenas.destroy', $userReview->id) }}" onsubmit="return confirm('¿Seguro que deseas eliminar tu reseña?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white text-xs font-semibold rounded-lg transition-colors">
                                        Eliminar reseña
                                    </button>
                                </form>
                            </div>
                        </div>

                        <!-- Review Edit Form Mode (Hidden by Default) -->
                        <div id="review-edit-form" class="hidden">
                            <form method="POST" action="{{ route('resenas.update', $userReview->id) }}" class="space-y-4">
                                @csrf
                                @method('PUT')
                                
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                    <div>
                                        <label for="calificacion_edit" class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Calificación</label>
                                        <select name="calificacion" id="calificacion_edit" required class="w-full px-3 py-2 border border-gray-300 rounded-xl focus:ring-1 focus:ring-blue-500 focus:border-blue-500 text-sm">
                                            @for($r = 5; $r >= 1; $r--)
                                                <option value="{{ $r }}" {{ $userReview->calificacion == $r ? 'selected' : '' }}>{{ $r }} {{ $r == 1 ? 'estrella' : 'estrellas' }}</option>
                                            @endfor
                                        </select>
                                    </div>
                                    <div>
                                        <label for="duracion_edit" class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Duración (horas)</label>
                                        <input type="number" name="duracion" id="duracion_edit" min="1" max="24" value="{{ $userReview->duracion }}" required class="w-full px-3 py-2 border border-gray-300 rounded-xl focus:ring-1 focus:ring-blue-500 focus:border-blue-500 text-sm">
                                    </div>
                                    <div>
                                        <label for="proyeccion_edit" class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Proyección</label>
                                        <select name="proyeccion" id="proyeccion_edit" required class="w-full px-3 py-2 border border-gray-300 rounded-xl focus:ring-1 focus:ring-blue-500 focus:border-blue-500 text-sm">
                                            <option value="Leve" {{ $userReview->proyeccion == 'Leve' ? 'selected' : '' }}>Leve</option>
                                            <option value="Moderado" {{ $userReview->proyeccion == 'Moderado' ? 'selected' : '' }}>Moderado</option>
                                            <option value="Intenso" {{ $userReview->proyeccion == 'Intenso' ? 'selected' : '' }}>Intenso</option>
                                        </select>
                                    </div>
                                </div>

                                <div>
                                    <label for="comentario_edit" class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Comentario</label>
                                    <textarea name="comentario" id="comentario_edit" rows="4" required class="w-full px-3 py-2 border border-gray-300 rounded-xl focus:ring-1 focus:ring-blue-500 focus:border-blue-500 text-sm">{{ $userReview->comentario }}</textarea>
                                </div>

                                <div class="flex space-x-3 pt-2">
                                    <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold rounded-lg transition-colors">
                                        Guardar cambios
                                    </button>
                                    <button type="button" onclick="toggleEditForm(false)" class="px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-700 text-xs font-semibold rounded-lg transition-colors">
                                        Cancelar
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                @else
                    <!-- Write Review Form -->
                    <div class="bg-white rounded-3xl p-8 border border-gray-100 shadow-sm">
                        <h3 class="text-xl font-bold text-gray-900 mb-6">Tu reseña</h3>
                        <form method="POST" action="{{ route('resenas.store', $perfume->id) }}" class="space-y-4">
                            @csrf
                            
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div>
                                    <label for="calificacion" class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Calificación</label>
                                    <select name="calificacion" id="calificacion" required class="w-full px-3 py-2 border border-gray-300 rounded-xl focus:ring-1 focus:ring-blue-500 focus:border-blue-500 text-sm">
                                        <option value="5">5 estrellas</option>
                                        <option value="4">4 estrellas</option>
                                        <option value="3">3 estrellas</option>
                                        <option value="2">2 estrellas</option>
                                        <option value="1">1 estrella</option>
                                    </select>
                                </div>
                                <div>
                                    <label for="duracion" class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Duración (horas)</label>
                                    <input type="number" name="duracion" id="duracion" min="1" max="24" placeholder="Ej: 8" required class="w-full px-3 py-2 border border-gray-300 rounded-xl focus:ring-1 focus:ring-blue-500 focus:border-blue-500 text-sm">
                                </div>
                                <div>
                                    <label for="proyeccion" class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Proyección</label>
                                    <select name="proyeccion" id="proyeccion" required class="w-full px-3 py-2 border border-gray-300 rounded-xl focus:ring-1 focus:ring-blue-500 focus:border-blue-500 text-sm">
                                        <option value="Leve">Leve</option>
                                        <option value="Moderado" selected>Moderado</option>
                                        <option value="Intenso">Intenso</option>
                                    </select>
                                </div>
                            </div>

                            <div>
                                <label for="comentario" class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Comentario</label>
                                <textarea name="comentario" id="comentario" rows="4" placeholder="Escribe tu reseña sobre esta fragancia..." required class="w-full px-3 py-2 border border-gray-300 rounded-xl focus:ring-1 focus:ring-blue-500 focus:border-blue-500 text-sm"></textarea>
                            </div>

                            <div class="pt-2">
                                <button type="submit" class="px-5 py-2.5 bg-gray-900 hover:bg-black text-white text-sm font-semibold rounded-xl transition-all shadow-sm">
                                    Enviar reseña
                                </button>
                            </div>
                        </form>
                    </div>
                @endif
            @else
                <div class="bg-white rounded-3xl p-8 border border-gray-100 shadow-sm text-center">
                    <p class="text-sm text-gray-500 mb-4">Inicia sesión o regístrate para compartir tu reseña de esta fragancia.</p>
                    <div class="flex justify-center space-x-3">
                        <a href="{{ route('login') }}" class="px-4 py-2 bg-gray-950 text-white rounded-xl text-xs font-semibold hover:bg-black transition-colors">Iniciar sesión</a>
                        <a href="{{ route('register') }}" class="px-4 py-2 bg-white text-gray-700 border border-gray-300 rounded-xl text-xs font-semibold hover:bg-gray-50 transition-colors">Registrarse</a>
                    </div>
                </div>
            @endauth
        </section>

        <!-- Other Users' Reviews Section -->
        <section>
            <h3 class="text-2xl font-bold text-gray-950 tracking-tight mb-6">Reseñas de usuarios</h3>

            @if($otherReviews->isEmpty())
                <div class="bg-white border border-gray-100 rounded-3xl p-8 text-center shadow-sm">
                    <p class="text-sm text-gray-500">Aún no hay otras reseñas para este perfume. ¡Sé el primero en dejar una!</p>
                </div>
            @else
                <div class="space-y-4">
                    @foreach($otherReviews as $review)
                        <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm flex flex-col justify-between">
                            <div class="flex justify-between items-start mb-3">
                                <div>
                                    <div class="font-bold text-gray-900 text-sm">@<span>{{ $review->user->nickname }}</span></div>
                                    <div class="text-xs text-gray-400 mt-0.5">{{ $review->created_at->format('d M Y') }}</div>
                                </div>
                                <div class="flex items-center text-yellow-400">
                                    @for($i = 1; $i <= 5; $i++)
                                        <svg class="w-4 h-4 {{ $i <= $review->calificacion ? 'text-yellow-400 fill-current' : 'text-gray-300' }}" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                        </svg>
                                    @endfor
                                </div>
                            </div>

                            <p class="text-sm text-gray-600 leading-relaxed mb-3">
                                {{ $review->comentario }}
                            </p>

                            <div class="text-xs text-gray-450 text-gray-500 font-semibold">
                                Duración: <span class="text-gray-900">{{ $review->duracion }} horas</span>
                                <span class="mx-2.5 text-gray-300">|</span>
                                Proyección: <span class="text-gray-900">{{ $review->proyeccion }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>
    </div>

    <!-- Toggle Script for Edit Mode -->
    <script>
        function toggleEditForm(show) {
            const displayEl = document.getElementById('review-display');
            const formEl = document.getElementById('review-edit-form');
            if (show) {
                displayEl.classList.add('hidden');
                formEl.classList.remove('hidden');
            } else {
                displayEl.classList.remove('hidden');
                formEl.classList.add('hidden');
            }
        }
    </script>
</body>
</html>
