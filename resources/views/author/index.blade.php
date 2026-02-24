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
        @if (session('success'))
            <div class="alert alert-success" role="alert">
                {{ session('success') }}
            </div>
        @endif
        <a href="{{ route('author.create') }}">Crea nuovo</a>
        <table class="table">
            <thead>
                <tr>
                    <th scope="col">#</th>
                    <th scope="col">Nome</th>
                    <th scope="col">Cognome</th>
                    <th scope="col">Conta Libri</th>
                    <th scope="col">Conta Pagine Totale</th>
                    <th scope="col">Media Pagine Totale</th>
                    <th scope="col">Azione</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($authors as $author)
                    <tr>
                        <th scope="row">#</th>
                        <td>{{ $author['firstname'] }}</td>
                        <td>{{ $author['lastname'] }}</td>
                        <td>{{ $author->books->count() }}</td>
                        <td>{{ $author->books->sum('pages') }}</td>
                        <td>{{ $author->books->avg('pages') }}</td>

                        <td>
                            {{-- <a href="{{ route('books.show', ['book' => $book]) }}" class="btn btn-warning">Dettagli</a> --}}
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
