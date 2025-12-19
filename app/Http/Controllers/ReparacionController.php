<?php

namespace App\Http\Controllers;

use App\Models\Reparacion;
use Illuminate\Http\Request;

class ReparacionController extends Controller
{
    public function index()
    {
        $reparaciones = Reparacion::getReparaciones();
        return view('reparaciones.index', compact('reparaciones'));
    }

    public function create()
    {
        return view('reparaciones.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'tipo_bicicleta' => 'required',
            'marca' => 'required',
            'reparacion' => 'required',
            'dueno' => 'required',
            'telefono' => 'required'
        ]);

        Reparacion::create($request->all());

        return redirect()->route('reparaciones.index')
            ->with('success', 'Reparación registrada correctamente');
    }

    public function edit(Reparacion $reparacione)
    {
        return view('reparaciones.edit', compact('reparacione'));
    }

    public function update(Request $request, Reparacion $reparacione)
    {
        $reparacione->update($request->all());

        return redirect()->route('reparaciones.index')
            ->with('success', 'Reparación actualizada');
    }
}
