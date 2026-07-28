<h1>Customers</h1>

<form action="{{route('Customers.store')}}" method="POST" enctype="multipart/form-data">

@csrf

<label>
    Nombre:
    <br>
    <input type="text" name="email">
</label>
<br>


<label>
    Nombre:
    <br>
    <input type="number" name="password">
</label>
<br>

<label>
    Nombre:
    <br>
    <input type="text" name="full_name">
</label>
<br>

<label>
    Nombre:
    <br>
    <input type="text" name="billing_address">
</label>
<br>

<label>
    Nombre:
    <br>
    <input type="text" name="default_shipping_address">
</label>
<br>

<label>
    Nombre:
    <br>
    <input type="text" name="country">
</label>
<br>

<label>
    Nombre:
    <br>
    <input type="number" name="phone">
</label>
<br>


<button type="submit">Crear:</button>
</form>