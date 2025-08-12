<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h1 class="text-2xl font-bold dark:text-white">
                Subir Imagen Decorativa
            </h1>
        </div>
    </x-slot>
<div class="max-w-md mx-auto p-6">
    @if ($errors->any())
        <div class="mb-4 p-2 bg-red-100 text-red-800 rounded">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <form action="{{ route('decoration.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf
        
        <div class="flex flex-col gap-4">
            <div class="flex items-center gap-4">
                <label for="image" class="block font-semibold mb-1 dark:text-white">Imagen</label>
                <input type="file" name="image" id="image" accept="image/*" class="w-3/4 border rounded px-3 py-2 dark:text-white file:bg-gray-700 file:text-white file:border-0 file:rounded file:px-3 file:py-2" required>
            </div>
        </div>
        <div class="flex justify-center py-2">
            <button type="submit" class="px-4 py-2 bg-green-600 dark:text-white rounded hover:bg-green-700">Subir Imagen</button>
            <a href="{{ route('decoration.index') }}" class="ml-2 px-4 py-2 bg-gray-300 text-white rounded hover:bg-gray-400">Volver</a>
        </div>
    </form>
</div>
</x-app-layout>