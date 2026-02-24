<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body>

    <div class="container mt-5">
        @auth
            <p>Ciao {{ Auth::user()->name }}, la tua email è {{ Auth::user()->email }}.</p>
            <hr>
            <p>
            <form action="/logout" method="POST">
                @csrf
                <button class="btn btn-danger" type="submit">Logout</button>
            </form>
            </p>
        @endauth

        @guest
            <p> Non sei registrato? <a href="/register">Clicca qui</a></p>
            <p> Sei gia registrato? <a href="/login">Clicca qui</a></p>

        @endguest
    </div>
    <div class="container mt-5">
        @if (session('success'))
            <div class="alert alert-success" role="alert">
                {{ session('success') }}
            </div>
        @endif
        <a href="{{ route('books.create') }}">Crea nuovo</a>
        <table class="table">
            <thead>
                <tr>
                    <th scope="col">#</th>
                    <th scope="col">Immagine</th>
                    <th scope="col">Nome</th>
                    <th scope="col">Autore</th>
                    <th scope="col">Pagine</th>
                    <th scope="col">Anno</th>
                    <th scope="col">Azione</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($books as $book)
                    <tr>
                        <th scope="row">#</th>
                        <td><img style="height:5rem" src="{{ Storage::url($book->image) }}" alt=""></td>
                        <td>{{ $book['name'] }}</td>
                        <td>{{ $book->author->id }} - {{ $book->author->firstname . ' ' . $book->author->lastname }}
                        </td>
                        <td>{{ $book['pages'] }}</td>
                        <td>{{ $book['year'] }}</td>
                        <td>
                            <a href="{{ route('books.show', ['book' => $book]) }}" class="btn btn-warning">Dettagli</a>
                            <a href="{{ route('books.edit', ['book' => $book]) }}" class="btn btn-warning">Modifica</a>
                        </td>
                    </tr>
                @endforeach


            </tbody>
        </table>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous">
    </script>
</body>

</html>
