<h1>Options</h1>

<form action="{{ route('Options.store') }}" method="POST">
    @csrf

    <label>
        Nombre:
        <br>
        <input type="text" name="option_name">
    </label>
    <br><br>

    <button type="submit">Crear</button>
</form>