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
        <form action="{{ route('books.update', ['book' => $book]) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="formControl1" class="form-label">Nome</label>
                <input type="text" value="{{ $book->name }}" class="form-control" id="formControl1"
                    placeholder="Inserisci nome Libro" name="name">
                @error('name')
                    <div class="alert alert-danger" role="alert">
                        {{ $message }}
                    </div>
                @enderror
            </div>
            <div class="mb-3">
                <label for="formControl2" class="form-label">Pagine del Libro</label>
                <input type="text" value="{{ $book->pages }}" class="form-control" id="formControl2" name="pages"
                    placeholder="Inserisci pagine del Libro">
                @error('pages')
                    <div class="alert alert-danger" role="alert">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="formControl3" class="form-label">Autore</label>
                <select name="author_id" class="form-select" aria-label="Default select example">
                    <option>Scegli Autore</option>
                    @foreach ($authors as $author)
                        <option @if ($author->id == $book->author_id) selected @endif value="{{ $author->id }}">
                            {{ $author->firstname }} {{ $author->lastname }}
                        </option>
                    @endforeach
                </select>
            </div>


            <div class="mb-3">
                <label for="formControl3" class="form-label">Categorie</label>
                @foreach ($categories as $category)
                    <div class="form-check">
                        <input @if ($book->categories->contains($category->id)) checked @endif class="form-check-input" type="checkbox"
                            value="{{ $category->id }}" name="categories[]" id="check-{{ $category->id }}">
                        <label class="form-check-label" for="check-{{ $category->id }}">
                            {{ $category->name }}
                        </label>
                    </div>
                @endforeach
            </div>


            <div class="mb-3">
                <label for="formControl3" class="form-label">Anno del Libro</label>
                <input type="text" value="{{ $book->year }} " class="form-control" id="formControl3"
                    placeholder="Inserisci anno del Libro" name="year">
                @error('year')
                    <div class="alert alert-danger" role="alert">
                        {{ $message }}
                    </div>
                @enderror
            </div>
            {{-- <div class="mb-3">
                <label for="formControl3" class="form-label">Cover Libro</label>
                <input type="file" class="form-control" id="formControl3" placeholder="Inserisci Copertina del libro"
                    name="image">
                @error('image')
                    <div class="alert alert-danger" role="alert">
                        {{ $message }}
                    </div>
                @enderror
            </div> --}}

            <button class="btn btn-info" type="submit">Aggiorna</button>
        </form>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous">
    </script>
</body>

</html>
