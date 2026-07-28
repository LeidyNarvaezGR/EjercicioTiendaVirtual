<h1>Categories</h1>

<form action="{{route('Categories.store')}}" method="POST" enctype="multipart/form-data">

@csrf

<label>
    Nombre:
    <br>
    <input type="text" name="name">
</label>
<br>


<label>
    Nombre:
    <br>
    <input type="text" name="description">
</label>
<br>



<button type="submit">Crear:</button>
</form>