<?php

namespace App\Http\Controllers;

use App\Models\Shop;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function index()
    {
        // Trae la tienda con sus personas/empleados y sus mascotas asociadas
        return response()->json(Shop::with(['people', 'pets'])->get(), 200);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            // Ajustado a las columnas que definimos antes para shops
            'lugar'     => 'required|string|max:150',
            'direccion' => 'required|string|max:150',
        ]);

        $shop = Shop::create($data);

        // Si envías un person_id, lo sincroniza en la tabla pivote (relación de muchos a muchos)
        if ($request->person_id) {
            $shop->people()->sync([$request->person_id]);
        }

        return response()->json($shop, 201);
    }

    public function show($id)
    {
        // Busca la tienda por ID cargando sus relaciones de personas y mascotas
        $shop = Shop::with(['people', 'pets'])->findOrFail($id);
        return response()->json($shop, 200);
    }

    public function update(Request $request, Shop $shop)
    {
        $data = $request->validate([
            'lugar'     => 'sometimes|required|string|max:150',
            'direccion' => 'sometimes|required|string|max:150',
        ]);

        $shop->update($data);

        return response()->json($shop, 200);
    }

    public function destroy(Shop $shop)
    {
        $shop->delete();

        return response()->json(['message' => 'Tienda eliminada correctamente'], 200);
    }

    // Método equivalente a getStudents, adaptado para obtener las mascotas de la tienda
    public function getPets(Shop $shop)
    {
        return response()->json($shop->pets, 200);
    }
}
