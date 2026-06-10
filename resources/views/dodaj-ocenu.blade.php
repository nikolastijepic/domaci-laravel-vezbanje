@vite(['resources/css/app.css', 'resources/js/app.js'])
<div class="container mt-5">
    <h1>Dodaj ocenu</h1>

    <form action="/dodaj-ocenu" method="POST">

        @if($errors->any())
            <p>Error: {{ $errors->first() }}</p>
        @endif

        @csrf

        <div class="mb-3">
            <label for="predmet" class="form-label">Predmet</label>
            <input type="text" class="form-control" id="predmet" name="predmet">
        </div>

        <div class="mb-3">
            <label for="ocena" class="form-label">Ocena</label>
            <input type="number" class="form-control" id="ocena" name="ocena" min="1" max="5">
        </div>

        <div class="mb-3">
            <label for="profesor" class="form-label">Profesor</label>
            <input type="text" class="form-control" id="profesor" name="profesor">
        </div>

        <button type="submit" class="btn btn-primary">
            Sačuvaj
        </button>
    </form>
</div>
