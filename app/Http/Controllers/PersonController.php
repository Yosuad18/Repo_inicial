<?php

namespace App\Http\Controllers;

use App\Models\Person;
use Illuminate\Http\Request;

class PersonController extends Controller
{
    public function index()
    {
        // Retorna todas las personas cargando los datos de su mascota asociada
        return response()->json(Person::with('pet')->get(), 200);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            // Como pusiste ->unique() en la migración, validamos que el pet_id no esté ya tomado por otra persona
            'pet_id'   => 'required|exists:pets,pet_id|unique:people,pet_id',
            'nombre'   => 'required|string|max:100',
            'apellido' => 'required|string|max:100',
        ]);

        $person = Person::create($data);

        // Cargamos la mascota antes de responder para ver el objeto completo
        return response()->json($person->load('pet'), 201);
    }

    public function show($id)
    {
        // Busca a la persona por su ID personalizado o lanza un error 404
        $person = Person::with('pet')->findOrFail($id);
        return response()->json($person, 200);
    }

    public function update(Request $request, Person $person)
    {
        $data = $request->validate([
            // Al actualizar, permitimos que mantenga su propio pet_id pero que no use el de otra persona
            'pet_id'   => 'sometimes|required|exists:pets,pet_id|unique:people,pet_id,' . $person->people_id . ',people_id',
            'nombre'   => 'sometimes|required|string|max:100',
            'apellido' => 'sometimes|required|string|max:100',
        ]);

        $person->update($data);

        return response()->json($person->load('pet'), 200);
    }

    public function destroy(Person $person)
    {
        $person->delete();

        return response()->json(['message' => 'Persona eliminada correctamente'], 200);
    }
}
