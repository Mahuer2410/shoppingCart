<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h1 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                Productos
            </h1>
            <a href="{{ route('products.create') }}" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">Nuevo Producto</a>
        </div>
    </x-slot>

    <div class="max-w-5xl mx-auto py-6">
        @if(session('success'))
            <div class="mb-4 text-green-600">{{ session('success') }}</div>
        @endif
        <table class="min-w-full bg-gray-300 dark:bg-gray-100 border-collapse ">
            <thead>
                <tr>
                    <th class="p-2 border ">Nombre</th>
                    <th class="p-2 border ">Precio</th>
                    <th class="p-2 border ">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                    <tr>
                        <td class="p-2 ">{{ $product->name }}</td>
                        <td class="p-2 text-center">${{ $product->price }}</td>
                        <td class="p-2 ">
                            <div class="flex justify-center">
                                <a href="{{ route('products.show', $product->id) }}" class="text-blue-600 underline">Ver</a>
                                <a href="{{ route('products.edit', $product->id) }}" class="ml-2 text-yellow-600 underline">Editar</a>
                                <form action="{{ route('products.destroy', $product->id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="ml-2 text-red-600 underline" onclick="return confirm('¿Seguro que deseas eliminar este producto?')">Eliminar</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="py-4 text-center">No hay productos registrados.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <div class="mt-4">
            {{ $products->links() }}
        </div>
    </div>
</x-app-layout> 
