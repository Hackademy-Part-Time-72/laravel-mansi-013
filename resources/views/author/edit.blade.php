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
        <form action="{{ route('author.update', ['author' => $author]) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="formControl1" class="form-label">Nome</label>
                <input type="text" value="{{ $author->firstname }}" class="form-control" id="formControl1"
                    placeholder="Inserisci nome Autore" name="firstname">
                @error('firstname')
                    <div class="alert alert-danger" role="alert">
                        {{ $message }}
                    </div>
                @enderror
            </div>
            <div class="mb-3">
                <label for="formControl1" class="form-label">Cognome</label>
                <input type="text" value="{{ $author->lastname }}" class="form-control" id="formControl1"
                    placeholder="Inserisci cognome Autore" name="lastname">
                @error('lastname')
                    <div class="alert alert-danger" role="alert">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <button class="btn btn-info" type="submit">Aggiorna</button>
        </form>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous">
    </script>
</body>

</html>
