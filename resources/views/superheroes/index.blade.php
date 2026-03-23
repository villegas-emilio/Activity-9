<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Laravel') }}</title>
</head>
    <body>
        <h1>All Superheroes</h1>
        <br>
        <a href="{{ route('superheroes.create')}}">Create Superhero</a>
        <br><br>

        <table>
            <thead>
                <tr>
                    <th>ID Superheroe</th>
                    <th>Superheroe Name</th>
                    <th>Real Name</th>
                    <th>Gender</th>
                    <th>ID Universe</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($superheroes as $superhero)
                    <tr>
                        <td>{{ $superhero->id }}</td>
                        <td>{{ $superhero->name }}</td>
                        <td>{{ $superhero->real_name }}</td>
                        <td>{{ $superhero->gender }}</td>
                        <td>{{ $superhero->id_universe }}</td>
                        <td>
                            <a href="{{ route('superheroes.show', $superhero->id) }}">View</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </body>
</html>