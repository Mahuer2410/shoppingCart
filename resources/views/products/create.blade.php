<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Crear Producto
        </h2>
    </x-slot>

    <div class="max-w-2xl mx-auto py-6">
        <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf

            <div>
                <x-input-label for="name" value="Nombre" />
                <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" required autofocus value="{{ old('name') }}" />
                <x-input-error :messages="$errors->get('name')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="description" value="Descripción" />
                <textarea id="description" name="description" class="mt-1 block w-full">{{ old('description') }}</textarea>
                <x-input-error :messages="$errors->get('description')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="price" value="Precio" />
                <x-text-input id="price" name="price" type="number" step="0.01" class="mt-1 block w-full" required value="{{ old('price') }}" />
                <x-input-error :messages="$errors->get('price')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="image" value="Imagen" />
                <input id="image" name="image" type="file" class="mt-1 block w-full" accept="image/*" />
                <x-input-error :messages="$errors->get('image')" class="mt-2" />
            </div>

            <div>
                <x-primary-button>Crear</x-primary-button>
                <a href="{{ route('products.index') }}" class="ml-4 text-gray-600 underline">Cancelar</a>
            </div>
        </form>
    </div>
</x-app-layout>
