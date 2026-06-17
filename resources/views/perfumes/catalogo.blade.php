<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Catálogo - Fragaria</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,750&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans bg-gray-50 text-gray-900 antialiased min-h-screen">
    <div class="flex min-h-screen">
        <!-- Sidebar -->
        <aside class="w-80 bg-white border-r border-gray-200 p-8 flex flex-col justify-between flex-shrink-0 min-h-screen sticky top-0">
            <div>
                <!-- Brand / Logo -->
                <h1 class="text-3xl font-extrabold tracking-tight text-gray-900 mb-6">
                    <a href="{{ route('perfumes.index') }}">Fragaria</a>
                </h1>

                <!-- User Profile Block -->
                @auth
                    <div class="bg-gray-150 p-4 rounded-xl mb-6 bg-gray-50 border border-gray-100 shadow-sm">
                        <div class="font-bold text-gray-900 text-base">@<span>{{ auth()->user()->nickname }}</span></div>
                        <div class="text-sm text-gray-500 mt-0.5">{{ auth()->user()->name }}</div>
                    </div>
                @else
                    <div class="bg-blue-50/50 border border-blue-100 p-4 rounded-xl mb-6">
                        <div class="text-sm text-blue-800 font-medium mb-2.5">Explora y reseña tus perfumes favoritos</div>
                        <div class="flex space-x-2">
                            <a href="{{ route('login') }}" class="text-xs font-semibold px-3 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">Iniciar sesión</a>
                            <a href="{{ route('register') }}" class="text-xs font-semibold px-3 py-2 bg-white text-blue-600 border border-blue-200 rounded-lg hover:bg-blue-50 transition-colors">Registrarse</a>
                        </div>
                    </div>
                @endauth

                <!-- Search and Filters Form -->
                <form id="filter-form" method="GET" action="{{ route('perfumes.index') }}">
                    <!-- Search Input -->
                    <div class="mb-6">
                        <div class="relative">
                            <input type="text" 
                                   name="search" 
                                   value="{{ $currentSearch }}" 
                                   placeholder="Buscar perfume..." 
                                   class="w-full pl-3 pr-10 py-2.5 border border-gray-300 rounded-xl focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500 text-sm shadow-sm transition-all"
                                   onchange="this.form.submit()">
                            @if($currentSearch)
                                <a href="{{ route('perfumes.index', ['marca' => $currentMarca, 'categoria' => $currentCategoria]) }}" class="absolute right-3 top-3 text-gray-400 hover:text-gray-650">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                </a>
                            @endif
                        </div>
                    </div>

                    <!-- Brand Filters -->
                    <div class="mb-6 border-t border-gray-100 pt-6">
                        <h3 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-4">Filtrar por marca</h3>
                        <div class="space-y-3">
                            <label class="flex items-center text-sm text-gray-700 font-medium cursor-pointer group">
                                <input type="radio" 
                                       name="marca" 
                                       value="all" 
                                       {{ $currentMarca == 'all' ? 'checked' : '' }} 
                                       onchange="this.form.submit()" 
                                       class="w-4 h-4 mr-3 text-blue-600 border-gray-300 focus:ring-blue-500 focus:ring-offset-0">
                                <span class="group-hover:text-gray-900 transition-colors">Todas</span>
                            </label>
                            @foreach($marcas as $marca)
                                <label class="flex items-center text-sm text-gray-700 font-medium cursor-pointer group">
                                    <input type="radio" 
                                           name="marca" 
                                           value="{{ $marca->id }}" 
                                           {{ $currentMarca == $marca->id ? 'checked' : '' }} 
                                           onchange="this.form.submit()" 
                                           class="w-4 h-4 mr-3 text-blue-600 border-gray-300 focus:ring-blue-500 focus:ring-offset-0">
                                    <span class="group-hover:text-gray-900 transition-colors">{{ $marca->nombre }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <!-- Category/Olfactory Filters -->
                    <div class="mb-6 border-t border-gray-100 pt-6">
                        <h3 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-4">Filtrar por familia olfativa</h3>
                        <div class="space-y-3">
                            <label class="flex items-center text-sm text-gray-700 font-medium cursor-pointer group">
                                <input type="radio" 
                                       name="categoria" 
                                       value="all" 
                                       {{ $currentCategoria == 'all' ? 'checked' : '' }} 
                                       onchange="this.form.submit()" 
                                       class="w-4 h-4 mr-3 text-blue-600 border-gray-300 focus:ring-blue-500 focus:ring-offset-0">
                                <span class="group-hover:text-gray-900 transition-colors">Todas</span>
                            </label>
                            @foreach($categorias as $categoria)
                                <label class="flex items-center text-sm text-gray-700 font-medium cursor-pointer group">
                                    <input type="radio" 
                                           name="categoria" 
                                           value="{{ $categoria->id }}" 
                                           {{ $currentCategoria == $categoria->id ? 'checked' : '' }} 
                                           onchange="this.form.submit()" 
                                           class="w-4 h-4 mr-3 text-blue-600 border-gray-300 focus:ring-blue-500 focus:ring-offset-0">
                                    <span class="group-hover:text-gray-900 transition-colors">{{ $categoria->nombre }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                </form>
            </div>

            <!-- Logout Button -->
            @auth
                <div class="border-t border-gray-150 pt-6">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full py-2.5 px-4 bg-gray-900 hover:bg-black text-white text-sm font-semibold rounded-xl transition-all shadow-sm">
                            Cerrar sesión
                        </button>
                    </form>
                </div>
            @endauth
        </aside>

        <!-- Main Content -->
        <main class="flex-1 p-12 bg-gray-50 overflow-y-auto">
            <div class="max-w-6xl mx-auto">
                <h2 class="text-3xl font-extrabold text-gray-900 tracking-tight mb-8">Catálogo de perfumes</h2>

                @if($perfumes->isEmpty())
                    <div class="bg-white border border-gray-200 rounded-2xl p-12 text-center shadow-sm">
                        <svg class="w-12 h-12 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <h3 class="text-lg font-bold text-gray-900 mb-1">No se encontraron perfumes</h3>
                        <p class="text-sm text-gray-500">Prueba ajustando los filtros o realizando otra búsqueda.</p>
                    </div>
                @else
                    <div class="grid grid-cols-1 xl:grid-cols-2 gap-6">
                        @foreach($perfumes as $perfume)
                            <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-sm flex hover:shadow-md transition-shadow relative">
                                <!-- Image Section -->
                                <div class="w-40 h-40 flex-shrink-0 bg-gray-100 rounded-xl overflow-hidden self-center border border-gray-100">
                                    @if($perfume->imagen)
                                        <img src="{{ asset($perfume->imagen) }}" alt="{{ $perfume->nombre }}" class="w-full h-full object-cover">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center bg-gray-100 text-gray-400">
                                            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path></svg>
                                        </div>
                                    @endif
                                </div>

                                <!-- Details Section -->
                                <div class="ml-5 flex-1 flex flex-col justify-between pr-24">
                                    <div>
                                        <!-- Brand and Badge -->
                                        <div class="text-xs text-gray-400 font-bold uppercase tracking-wider mb-0.5">{{ $perfume->marca->nombre }}</div>
                                        <h3 class="text-xl font-bold text-gray-900 leading-tight mb-2">{{ $perfume->nombre }}</h3>
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-gray-100 text-gray-600 mb-3 border border-gray-100">
                                            {{ $perfume->categoria->nombre }}
                                        </span>
                                        
                                        <p class="text-xs text-gray-505 text-gray-500 line-clamp-2 leading-relaxed mb-4">
                                            {{ $perfume->descripcion }}
                                        </p>
                                    </div>

                                    <div>
                                        <!-- Projection and Duration -->
                                        <div class="text-xs text-gray-600 font-medium space-y-1 mb-3">
                                            <div>Duración: <span class="font-bold text-gray-900">{{ $perfume->duracion }} horas</span></div>
                                            <div>Proyección: <span class="text-blue-600 font-semibold">{{ $perfume->proyeccion }}</span></div>
                                        </div>

                                        <!-- Stars and reviews count -->
                                        <div class="flex items-center">
                                            <div class="flex items-center text-yellow-400 mr-2">
                                                @php $rating = round($perfume->calificacion); @endphp
                                                @for($i = 1; $i <= 5; $i++)
                                                    <svg class="w-4 h-4 {{ $i <= $rating ? 'text-yellow-400 fill-current' : 'text-gray-250 text-gray-300' }}" fill="currentColor" viewBox="0 0 20 20">
                                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                                    </svg>
                                                @endfor
                                            </div>
                                            <span class="text-xs text-gray-400 font-medium">({{ $perfume->resenas->count() }} reviews)</span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Detail Link Button -->
                                <a href="{{ route('perfumes.show', $perfume->id) }}" class="absolute right-5 top-5 px-3 py-1.5 bg-blue-50 text-blue-600 hover:bg-blue-105 hover:bg-blue-100 rounded-lg text-xs font-bold transition-colors shadow-sm">
                                    Ver detalle
                                </a>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </main>
    </div>
</body>
</html>
