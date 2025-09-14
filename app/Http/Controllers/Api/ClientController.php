<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Client;

class ClientController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $clients = Client::all();
        return response()->json($clients);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'rut_empresa' => 'required|unique:clients',
            'rubro' => 'required',
            'razon_social' => 'required',
            'telefono' => 'required',
            'direccion' => 'required',
            'nombre_contacto' => 'required',
            'email_contacto' => 'required|email'
        ]);
        
        $client = Client::create($validated);
        
        return response()->json($client, 201);
    }

    public function show(string $id)
    {
        $client = Client::findOrFail($id);
        return response()->json($client);
    }

    public function update(Request $request, string $id)
    {
        $client = Client::findOrFail($id);
        
        $validated = $request->validate([
            'rut_empresa' => 'required|unique:clients,rut_empresa,' . $id,
            'rubro' => 'required',
            'razon_social' => 'required',
            'telefono' => 'required',
            'direccion' => 'required',
            'nombre_contacto' => 'required',
            'email_contacto' => 'required|email'
        ]);
        
        $client->update($validated);
        
        return response()->json($client);
    }

    public function destroy(string $id)
    {
        $client = Client::findOrFail($id);
        $client->delete();
        
        return response()->json(['message' => 'Cliente eliminado exitosamente']);
    }
}
