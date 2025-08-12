<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Detalle del Producto
        </h2>
    </x-slot>

    <div class="max-w-2xl mx-auto py-6">
        <div class="mb-4">
            <strong>Nombre:</strong> {{ $product->name }}
        </div>
        <div class="mb-4">
            <strong>Descripción:</strong> {{ $product->description }}
        </div>
        <div class="mb-4">
            <strong>Precio:</strong> ${{ $product->price }}
        </div>
        <div class="mb-4">
            <strong>Imagen:</strong><br>
            @if($product->image)
                <img src="{{ asset('images/products/' . $product->image) }}" alt="Imagen del producto" class="h-32">
            @else
                <span>No hay imagen</span>
            @endif
        </div>
        <div>
            <a href="{{ route('products.index') }}" class="text-gray-600 underline">Volver al listado</a>
        </div>
    </div>
</x-app-layout>
