<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Editar Producto
        </h2>
    </x-slot>

    <div class="max-w-2xl mx-auto py-6">
        <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <x-input-label for="name" value="Nombre" />
                <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" required autofocus value="{{ old('name', $product->name) }}" />
                <x-input-error :messages="$errors->get('name')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="description" value="Descripción" />
                <textarea id="description" name="description" class="mt-1 block w-full">{{ old('description', $product->description) }}</textarea>
                <x-input-error :messages="$errors->get('description')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="price" value="Precio" />
                <x-text-input id="price" name="price" type="number" step="0.01" class="mt-1 block w-full" required value="{{ old('price', $product->price) }}" />
                <x-input-error :messages="$errors->get('price')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="image" value="Imagen" />
                <input id="image" name="image" type="file" class="mt-1 block w-full" accept="image/*" />
                <x-input-error :messages="$errors->get('image')" class="mt-2" />
                @if($product->image)
                    <div class="mt-2">
                        <img src="{{ asset('images/products/' . $product->image) }}" alt="Imagen actual" class="h-24">
                    </div>
                @endif
            </div>

            <div>
                <x-primary-button>Actualizar</x-primary-button>
                <a href="{{ route('products.index') }}" class="ml-4 text-gray-600 underline">Cancelar</a>
            </div>
        </form>
    </div>
</x-app-layout>
