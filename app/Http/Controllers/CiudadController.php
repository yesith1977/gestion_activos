<?php

namespace App\Http\Controllers;

use App\Models\Ciudad;
use Illuminate\Http\Request;

class CiudadController extends Controller
{


    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $ciudades = Ciudad::orderBy('nombrec')
            ->paginate(14);

        return view('ciudad.index', compact('ciudades'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('ciudad.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'sigla'   => 'required|max:5',
            'nombrec' => 'required|max:100',
        ]);

        Ciudad::create([
            'sigla'   => $request->sigla,
            'nombrec' => $request->nombrec,
        ]);

        return redirect('/ciudad')
            ->with('success', 'Ciudad creada correctamente');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $ciudad = Ciudad::findOrFail($id);

        return view('ciudad.show', compact('ciudad'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $ciudad = Ciudad::findOrFail($id);

        return view('ciudad.edit', compact('ciudad'));
    }

    public function update(Request $request, $id)
    {
        $ciudad = Ciudad::findOrFail($id);

        $ciudad->sigla = $request->sigla;
        $ciudad->nombrec = $request->nombrec;

        $ciudad->save();

        return redirect('/ciudades')
            ->with('success', 'Ciudad actualizada correctamente');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
