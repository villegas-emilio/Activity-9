<?php

use Illuminate\Support\Facades\Route;
use App\Models\Superheroes;
use App\Models\Universe;
use App\Http\Controllers\UniverseController;
use App\Http\Controllers\SuperheroController;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('universes', UniverseController::class);

Route::resource('superheroes', SuperheroController::class);

Route::get('/', function () {
    $superhero = Superheroes::where('gender', 'male')->get();

    return response()->json([
        'superhero' => $superhero
    ]);
});

//Route::get('/universes', [UniverseController::class, 'index']);


