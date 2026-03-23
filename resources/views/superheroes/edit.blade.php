<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <title>{{ config('app.name', 'Laravel') }}</title>
</head>
    <body>
        <h1>Edit Superhero</h1>

        <form action="{{ route('superheroes.update', $superhero->id) }}" method="POST">
            @csrf
            @method('patch')
            <label>Superhero Name *</label>
            <input type="text" name="name" value="{{ $superhero->name }}" />
            <br></br>

            <label>Real Name *</label>
            <input type="text" name="real_name" value="{{ $superhero->real_name }}" />
            <br></br>

            <label>Gender *</label>
            <select name="gender">
                <option value="male" @selected($superhero->gender == 'male')>Male</option>
                <option value="female" @selected($superhero->gender == 'female')>Female</option>
            </select>
            <br></br>

            <label>ID Universe *</label>
            <input type="text" name="id_universe" value="{{ $superhero->id_universe }}" >
            <br></br>

            <input type="submit" value="Edit Superhero" />
        </form>
    </body>
</html>