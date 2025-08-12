<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'BatesTorpedo') }} - Búsqueda de Productos</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,600&display=swap" rel="stylesheet" />
    
    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased"
    @if(isset($bgImage) && $bgImage)
    style="background: url('{{ asset('storage/' . $bgImage->image_path) }}') no-repeat center center fixed; background-size: cover;"
    @endif>

    <!-- Navbar público -->
    <x-navbar />
    
    <div class="min-h-screen pt-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <!-- Header -->
            <div class="mb-8">
                <h1 class="text-3xl font-bold text-gray-900 dark:text-white mb-2">
                    @if($query)
                        Resultados de búsqueda: "{{ $query }}"
                    @else
                        Catálogo de Productos
                    @endif
                </h1>
                <p class="text-gray-600 dark:text-gray-400">
                    @if($query)
                        Encontramos {{ $products->total() }} producto(s) que coinciden con tu búsqueda.
                    @else
                        Explora nuestro catálogo de productos disponibles. Todos los productos están disponibles para compra.
                    @endif
                </p>
            </div>

            <!-- Formulario de búsqueda -->
            <div class="mb-8">
                <form action="{{ route('products.search') }}" method="GET" class="max-w-2xl">
                    <div class="flex gap-2">
                        <input 
                            type="search" 
                            name="q" 
                            value="{{ $query }}" 
                            placeholder="Buscar productos por nombre o descripción..." 
                            class="flex-1 px-4 py-3 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-800 dark:border-gray-600 dark:text-white"
                        >
                        <button type="submit" class="px-6 py-3 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition-colors">
                            Buscar
                        </button>
                        @if($query)
                            <a href="{{ route('products.search') }}" class="px-6 py-3 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition-colors">
                                Limpiar
                            </a>
                        @endif
                    </div>
                </form>
            </div>

            <!-- Resultados -->
            @if($products->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                    @foreach($products as $product)
                        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-shadow">
                            @if($product->image)
                                <div class="aspect-w-16 aspect-h-9">
                                    <img src="{{ asset('images/products/' . $product->image) }}" 
                                         alt="{{ $product->name }}" 
                                         class="w-full h-48 object-cover">
                                </div>
                            @else
                                <div class="w-full h-48 bg-gray-200 dark:bg-gray-700 flex items-center justify-center">
                                    <span class="text-gray-500 dark:text-gray-400">Sin imagen</span>
                                </div>
                            @endif
                            
                            <div class="p-4">
                                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">
                                    {{ $product->name }}
                                </h3>
                                @if($product->description)
                                    <p class="text-gray-600 dark:text-gray-400 text-sm mb-3 line-clamp-2">
                                        {{ $product->description }}
                                    </p>
                                @endif
                                <div class="flex items-center justify-between">
                                    <span class="text-xl font-bold text-blue-600 dark:text-blue-400">
                                        ${{ number_format($product->price, 2) }}
                                    </span>
                                    @auth
                                        <a href="{{ route('products.show', $product->id) }}" 
                                           class="text-blue-600 hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-300 text-sm font-medium">
                                            Ver detalles
                                        </a>
                                    @else
                                        <a href="{{ route('login') }}" 
                                           class="text-blue-600 hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-300 text-sm font-medium">
                                            Iniciar sesión para ver
                                        </a>
                                    @endauth
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                
                <!-- Paginación -->
                <div class="mt-8">
                    {{ $products->links() }}
                </div>
            @else
                <div class="text-center py-12">
                    <div class="text-gray-400 dark:text-gray-500 mb-4">
                        <svg class="mx-auto h-12 w-12" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-2">
                        @if($query)
                            No se encontraron productos
                        @else
                            No hay productos disponibles
                        @endif
                    </h3>
                    <p class="text-gray-600 dark:text-gray-400">
                        @if($query)
                            No se encontraron productos que coincidan con "{{ $query }}".
                        @else
                            Aún no hay productos en el catálogo.
                        @endif
                    </p>
                </div>
            @endif
        </div>
    </div>
</body>
</html> 