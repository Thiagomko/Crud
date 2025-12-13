<?php

namespace App\Http\Controllers;

use App\Models\Piscina;
use Illuminate\Http\Request;

class PiscinasController extends Controller
{
    public function index()
    {
        $piscinas = Piscina::all();
        return view('piscinas.index', compact('piscinas'));
    }

    public function create()
    {
        return view('piscinas.create');
    }

    public function store(Request $request)
    {
        Piscina::create($request->all());
        return redirect()->route('piscinas.index')->with('success', 'Piscina cadastrada com sucesso!');
    }

    public function show($id)
    {
        $piscina = Piscina::findOrFail($id);
        return view('piscinas.show', compact('piscina'));
    }

    public function edit($id)
    {
        $piscina = Piscina::findOrFail($id);
        return view('piscinas.edit', compact('piscina'));
    }

    public function update(Request $request, $id)
    {
        $piscina = Piscina::findOrFail($id);
        $piscina->update($request->all());

        return redirect()->route('piscinas.index')->with('success', 'Piscina atualizada!');
    }

    public function destroy($id)
    {
        $piscina = Piscina::findOrFail($id);
        $piscina->delete();

        return redirect()->route('piscinas.index')->with('success', 'Piscina removida!');
    }
}
