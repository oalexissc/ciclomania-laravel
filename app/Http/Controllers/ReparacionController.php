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
            'tipo_bicicleta' => 'required|regex:/^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s-]+$/',
            'marca' => 'required|regex:/^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s-]+$/',
            'reparacion' => 'required',
            'dueno' => 'required|regex:/^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s-]+$/',
            'telefono' => 'required|regex:/^[0-9\s()-]+$/'
        ], [
            'tipo_bicicleta.required' => 'Debes ingresar el tipo de bicicleta.',
            'tipo_bicicleta.regex' => 'El tipo de bicicleta solo puede contener letras, espacios o guiones.',
            'marca.required' => 'Debes ingresar la marca.',
            'marca.regex' => 'La marca solo puede contener letras, espacios o guiones.',
            'reparacion.required' => 'Debes describir la reparación.',
            'dueno.required' => 'Debes ingresar el nombre del dueño.',
            'dueno.regex' => 'El nombre del dueño solo puede contener letras, espacios o guiones.',
            'telefono.required' => 'Debes ingresar un número de teléfono.',
            'telefono.regex' => 'El teléfono solo puede contener números, espacios, guiones o paréntesis.'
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
        $request->validate([
            'tipo_bicicleta' => 'required|regex:/^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s-]+$/',
            'marca' => 'required|regex:/^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s-]+$/',
            'reparacion' => 'required',
            'dueno' => 'required|regex:/^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s-]+$/',
            'telefono' => 'required|regex:/^[0-9\s()-]+$/'
        ], [
            'tipo_bicicleta.required' => 'Debes ingresar el tipo de bicicleta.',
            'tipo_bicicleta.regex' => 'El tipo de bicicleta solo puede contener letras, espacios o guiones.',
            'marca.required' => 'Debes ingresar la marca.',
            'marca.regex' => 'La marca solo puede contener letras, espacios o guiones.',
            'reparacion.required' => 'Debes describir la reparación.',
            'dueno.required' => 'Debes ingresar el nombre del dueño.',
            'dueno.regex' => 'El nombre del dueño solo puede contener letras, espacios o guiones.',
            'telefono.required' => 'Debes ingresar un número de teléfono.',
            'telefono.regex' => 'El teléfono solo puede contener números, espacios, guiones o paréntesis.'
        ]);

        $reparacione->update($request->all());

        return redirect()->route('reparaciones.index')
            ->with('success', 'Reparación actualizada');
    }
}
