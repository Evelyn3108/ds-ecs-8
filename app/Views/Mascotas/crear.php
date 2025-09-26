<h1>Nueva Mascota</h1>
<form action="<?= BASE_URL ?>/mascotas/guardar" method="POST">
    Nombre: <input name="nombre"><br>
    Especie: <input name="especie"><br>
    Raza: <input name="raza"><br>
    Edad: <input name="edad"><br>
    Propietario: <input name="propietario"><br>
    <button type="submit">Guardar</button>
</form>
