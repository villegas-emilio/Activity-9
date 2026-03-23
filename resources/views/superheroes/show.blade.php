<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Laravel') }}</title>
</head>
    <body>
        <h1>{{ $superhero->name }}</h1>
        <table>
            <tbody>
                <tr>
                    <th>Real Name</th>
                    <td>{{ $superhero->real_name }}</td>
                </tr>
                <tr>
                    <th>Gender</th>
                    <td>{{ $superhero->gender }}</td>
                </tr>
                <tr>
                    <th>ID Universe</th>
                    <td>{{ $superhero->id_universe }}</td>
                </tr>
            </tbody>
        </table>

        <br>

        <a href="{{ route('superheroes.edit', $superhero->id) }}">Edit Superhero</a>

        <br><br>

        <form action="{{ route('superheroes.destroy', $superhero->id) }}" method="POST">
            @csrf
            @method('delete')
            <button type="submit">Delete Superhero</button>
        </form>

    </body>
</html>