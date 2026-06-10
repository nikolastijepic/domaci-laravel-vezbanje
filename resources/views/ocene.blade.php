@vite(['resources/css/app.css', 'resources/js/app.js']);
<div class="container mt-5">
        <h1>Ocene</h1>
        <table class="table table-striped table-hover">
            <thead>
            <tr>
                <th>Predmet</th>
                <th>Ocena</th>
                <th>Profesor</th>
                <th>Kreirano</th>
            </tr>
            </thead>
            <tbody>
            @foreach($ocene as $ocena)
                <tr>
                    <td>{{ $ocena->predmet }}</td>
                    <td>{{ $ocena->ocena }}</td>
                    <td>{{ $ocena->profesor }}</td>
                    <td>{{ $ocena->created_at }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
