<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h1 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                Imágenes Decorativas
            </h1>
            <a href="{{ route('decoration.create') }}" class=" px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 transition">
                Subir nueva imagen
            </a>
        </div>
    </x-slot>
    
    <div class="max-w-4xl mx-auto p-6">
        
        @if(session('success'))
            <div class="mb-4 p-2 bg-green-100 text-green-800 rounded dark:bg-green-900 dark:text-green-100">{{ session('success') }}</div>
        @endif
        <!--Listado de imagenes-->
        <div class="max-w-xl mx-auto mt-4 space-y-4">
            @forelse($images as $image)
                <div class="rounded py-4 px-6 flex flex-col items-center bg-blue-200/70 dark:bg-gray-800/50 backdrop-blur-md shadow-2xl shadow-gray-500/20 dark:shadow-none w-auto min-w-fit mx-auto">
                    <span class="font-semibold capitalize mb-2 text-gray-900 dark:text-white">
                        {{ $image->position == 'background' ? 'Fondo de página principal' : $image->position }}
                    </span>
                    <img src="{{ asset('storage/' . $image->image_path) }}" alt="Decoración {{ $image->position }}" class="w-20 h-40 object-contain mb-2">
                    <span class="text-xs text-gray-700 dark:text-gray-300 mb-2">{{ $image->image_path }}</span>
                    @if($image->is_background)
                        <span class="px-2 py-1 bg-green-600 text-xs rounded mb-2 dark:text-white">Fondo actual</span>
                    @endif
                    <form action="{{ route('decoration.setbg', $image->id) }}" method="POST" class="mb-2">
                        @csrf
                        @method('PATCH')
                        @if(!$image->is_background && $image->position == 'background')
                            <button type="submit" class="px-2 py-1 bg-green-500 text-xs rounded dark:text-white hover:bg-green-700">Usar como fondo</button>
                        @elseif($image->is_background)
                            <button type="submit" name="remove_bg" value="1" class="px-2 py-1 bg-gray-500 text-white text-xs rounded hover:bg-gray-700">Quitar fondo</button>
                        @endif
                    </form>
                    <form action="{{ route('decoration.toggleCarousel', $image->id) }}" method="POST" class="mb-2">
                        @csrf
                        @method('PATCH')
                        @if($image->is_carousel)
                            <button type="submit" name="remove_carousel" value="1" class="px-2 py-1 bg-yellow-500 text-xs rounded dark:text-white hover:bg-yellow-700">Quitar del carrusel</button>
                        @else
                            <button type="submit" class="px-2 py-1 bg-blue-500 text-xs rounded dark:text-white hover:bg-blue-700">Agregar al carrusel</button>
                        @endif
                    </form>
                    <form action="{{ route('decoration.destroy', $image->id) }}" method="POST" onsubmit="return confirm('¿Seguro que deseas eliminar esta imagen?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="px-2 py-1 bg-red-600 text-white text-xs rounded hover:bg-red-800">Eliminar</button>
                    </form>
                    <form action="{{ route('decoration.setPosition', $image->id) }}" method="POST" class="mb-2">
                        @csrf
                        @method('PATCH')
                        <select name="position" onchange="this.form.submit()" class="border rounded px-2 py-1">
                            <option value="">Sin posición</option>
                            <option value="top" @if($image->position == 'top') selected @endif>Superior</option>
                            <option value="left" @if($image->position == 'left') selected @endif>Lateral Izquierdo</option>
                            <option value="right" @if($image->position == 'right') selected @endif>Lateral Derecho</option>
                            <option value="background" @if($image->position == 'background') selected @endif>Fondo de página principal</option>
                        </select>
                    </form>
                </div>
            @empty
                <p class="text-center">No hay imágenes decorativas cargadas.</p>
            @endforelse
        </div>
    </div>
</x-app-layout> 