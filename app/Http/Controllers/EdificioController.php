<?php

namespace App\Http\Controllers;

use App\Models\Edificio;
use App\Http\Requests\StoreEdificioRequest;
use App\Http\Requests\UpdateEdificioRequest;
use Illuminate\Http\Request;

class EdificioController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return \App\Models\Edificio::all();

    }

    /**
     * Store a newly created resource in storage.
     */
        public function store(Request $request)
        {
            return \App\Models\Edificio::create([
                'nombre' => $request->nombre
            ]);
        }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $edificio = \App\Models\Edificio::with('aulas')->find($id);
        return response()->json($edificio);
    }

    /**
     * Update the specified resource in storage.
     */
        public function update(Request $request, $id)
        {
            $edificio = Edificio::findOrFail($id);

            $edificio->update([
                'nombre' => $request->nombre
            ]);

            return response()->json($edificio);
        }

    /**
     * Remove the specified resource from storage.
     */
public function destroy($id)
{
    $edificio = Edificio::findOrFail($id);
    $edificio->delete();

    return response()->json([
        "mensaje" => "Edificio eliminado correctamente"
    ]);
}
    
}
