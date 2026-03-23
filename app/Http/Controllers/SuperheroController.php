<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Superheroes;
use App\Models\Universe;

class SuperheroController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $superheroes = Superheroes::with('universe')->get();

        return view('superheroes.index', compact('superheroes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $universes = Universe::all();

        return view('superheroes.create', compact('universes'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        Superheroes::create([
            'name' => $request->name,
            'real_name' => $request->real_name,
            'gender' => $request->gender,
            'id_universe' => $request->id_universe
        ]);

        return redirect()->route('superheroes.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $superhero = Superheroes::findOrFail($id);
        return view('superheroes.show', compact('superhero'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $superhero = Superheroes::findOrFail($id);
        $universes = Universe::all();

        return view('superheroes.edit', compact('superhero', 'universes'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $superhero = Superheroes::findOrFail($id);
        $superhero->update([
            'name' => $request->name,
            'real_name' => $request->real_name,
            'gender' => $request->gender,
            'id_universe' => $request->id_universe
        ]);

        return redirect()->route('superheroes.show', $superhero->id);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $superhero = Superheroes::findOrFail($id);

        $superhero->delete();
        return redirect()->route('superheroes.index');
    }
}
