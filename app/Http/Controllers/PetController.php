<?php

namespace App\Http\Controllers;

use App\Models\Pet;
use Illuminate\Http\Request;
use Cloudinary\Cloudinary;

class PetController extends Controller
{
    private function cloudinary(): Cloudinary
    {
        return new Cloudinary(config('services.cloudinary.url'));
    }

    /**
     * Helper para extraer el public_id de la URL de Cloudinary
     */
    private function getPublicIdFromUrl($url)
    {
        if (!$url) return null;
        
        // Extrae la parte después de /upload/vxxxxxxxxx/mascotas/nombre_archivo.ext
        $path = parse_url($url, PHP_URL_PATH);
        $segments = explode('/', $path);
        
        // Busca el segmento 'mascotas' y une lo que sigue sin la extensión
        $index = array_search('mascotas', $segments);
        if ($index !== false) {
            $filename = implode('/', array_slice($segments, $index));
            return pathinfo($filename, PATHINFO_FILENAME);
        }
        
        return null;
    }

    public function index()
    {
        return response()->json(Pet::with('shop')->get(), 200);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'shop_id' => 'required|exists:shops,id', // Cambia a shop_id si tu tabla shops usa shop_id
            'nombre'  => 'required|string|max:100',
            'edad'    => 'required|string|max:50',
            'foto'    => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            $upload = $this->cloudinary()->uploadApi()->upload(
                $request->file('foto')->getRealPath(),
                ['folder' => 'mascotas']
            );
            // Guardamos la URL segura directamente en tu campo 'foto'
            $data['foto'] = $upload['secure_url'];
        }

        $pet = Pet::create($data);

        return response()->json($pet->load('shop'), 201);
    }

    public function show(Pet $pet)
    {
        return response()->json($pet->load('shop'), 200);
    }

    public function update(Request $request, Pet $pet)
    {
        $data = $request->validate([
            'shop_id' => 'sometimes|required|exists:shops,id',
            'nombre'  => 'sometimes|required|string|max:100',
            'edad'    => 'sometimes|required|string|max:50',
            'foto'    => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            // Extrae y destruye la foto anterior en Cloudinary usando la URL vieja
            $publicId = $this->getPublicIdFromUrl($pet->foto);
            if ($publicId) {
                $this->cloudinary()->uploadApi()->destroy('mascotas/' . $publicId);
            }

            // Sube la nueva foto
            $upload = $this->cloudinary()->uploadApi()->upload(
                $request->file('foto')->getRealPath(),
                ['folder' => 'mascotas']
            );
            $data['foto'] = $upload['secure_url'];
        }

        $pet->update($data);

        return response()->json($pet->load('shop'), 200);
    }

    public function destroy(Pet $pet)
    {
        // Extrae y destruye la foto en Cloudinary antes de borrar el registro
        $publicId = $this->getPublicIdFromUrl($pet->foto);
        if ($publicId) {
            $this->cloudinary()->uploadApi()->destroy('mascotas/' . $publicId);
        }

        $pet->delete();

        return response()->json(['message' => 'Mascota eliminada correctamente'], 200);
    }
}
