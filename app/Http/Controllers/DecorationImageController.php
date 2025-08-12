<?php

namespace App\Http\Controllers;

use App\Models\DecorationImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DecorationImageController extends Controller
{
    public function index()
    {
        $images = DecorationImage::all();
        return view('decoration.index', compact('images'));
    }

    public function create()
    {
        return view('decoration.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            // 'position' => 'required|in:top,left,right,background', // Ya no se requiere
            'image' => 'required|image|mimes:jpg,jpeg,png|max:2048',
            'is_background' => 'nullable|boolean',
            'is_carousel' => 'nullable|boolean',
        ]);

        $path = $request->file('image')->store('decorations', 'public');

        DecorationImage::create([
            'position' => null, // Se deja sin posición al crear
            'image_path' => $path,
            'is_background' => false,
            'is_carousel' => $request->has('is_carousel'),
        ]);

        return redirect()->route('decoration.index')->with('success', 'Imagen decorativa cargada correctamente.');
    }

    public function setBackground(Request $request, DecorationImage $image)
    {
        if ($request->has('remove_bg')) {
            $image->is_background = false;
            $image->save();
            return redirect()->route('decoration.index')->with('success', 'Fondo deshabilitado.');
        }
        // Solo permitir si la posición es background
        if ($image->position === 'background') {
            DecorationImage::where('is_background', true)->update(['is_background' => false]);
            $image->is_background = true;
            $image->save();
            return redirect()->route('decoration.index')->with('success', 'Imagen establecida como fondo.');
        }
        return redirect()->route('decoration.index')->with('success', 'Solo imágenes de tipo fondo pueden ser establecidas como fondo.');
    }

    public function destroy(DecorationImage $image)
    {
        // Eliminar archivo físico si existe
        if ($image->image_path && \Storage::disk('public')->exists($image->image_path)) {
            \Storage::disk('public')->delete($image->image_path);
        }
        $image->delete();
        return redirect()->route('decoration.index')->with('success', 'Imagen eliminada correctamente.');
    }

    public function toggleCarousel(Request $request, DecorationImage $image)
    {
        if ($request->has('remove_carousel')) {
            $image->is_carousel = false;
        } else {
            $image->is_carousel = true;
        }
        $image->save();
        return redirect()->route('decoration.index')->with('success', 'Estado del carrusel actualizado.');
    }

    public function setPosition(Request $request, DecorationImage $image)
    {
        $image->position = $request->input('position');
        $image->save();
        return redirect()->route('decoration.index')->with('success', 'Posición actualizada.');
    }
} 