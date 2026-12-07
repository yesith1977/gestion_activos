<?php

namespace App\Http\Controllers;

use App\Models\Ciudad;
use App\Models\Oficina;
use Illuminate\Http\Request;

class OficinaController extends Controller
{
    public function index()
    {
        $oficinas = Oficina::with('ciudad')
            ->orderBy('oficina')
            ->paginate(14);

        return view('oficinas.index', compact('oficinas'));
    }

    public function create()
    {
        $ciudades = Ciudad::orderBy('nombrec')->get();

        return view('oficinas.create', compact('ciudades'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'oficina' => 'required|string',
            'sigla' => 'required|string',
            'direccion' => 'required|string',
            'idciu' => 'required|exists:ciudades,idciu',
        ]);

        $oficina = new Oficina();
        $oficina->idciu = $validated['idciu'];
        $oficina->oficina = $validated['oficina'];
        $oficina->sigla = $validated['sigla'];
        $oficina->direccion = $validated['direccion'];
        $oficina->save();

        return redirect('/oficinas')
            ->with('success', 'Oficina creada correctamente');
    }

    public function show($id)
    {
        $oficina = Oficina::with('ciudad')->findOrFail($id);

        return view('oficinas.show', compact('oficina'));
    }

    public function edit($id)
    {
        $oficina = Oficina::findOrFail($id);
        $ciudades = Ciudad::orderBy('nombrec')->get();

        return view('oficinas.edit', compact('oficina', 'ciudades'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'oficina' => 'required|string',
            'sigla' => 'required|string',
            'direccion' => 'required|string',
            'idciu' => 'required|exists:ciudades,idciu',
        ]);

        $oficina = Oficina::findOrFail($id);
        $oficina->idciu = $validated['idciu'];
        $oficina->oficina = $validated['oficina'];
        $oficina->sigla = $validated['sigla'];
        $oficina->direccion = $validated['direccion'];
        $oficina->save();

        return redirect('/oficinas')
            ->with('success', 'Oficina actualizada correctamente');
    }

    public function destroy($id)
    {
        $oficina = Oficina::findOrFail($id);
        $oficina->delete();

        return redirect('/oficinas')
            ->with('success', 'Oficina eliminada correctamente');
    }
}
