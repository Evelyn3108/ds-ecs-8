<h1>Editar Mascota</h1>
<form action="<?= BASE_URL ?>/mascotas/actualizar/<?= $mascota->Id; ?>" method="POST">
    Nombre: <input name="nombre" value="<?= $mascota->Nombre; ?>"><br>
    Eespecie: <input name="especie" value="<?= $mascota->Especie; ?>"><br>
    Raza: <input name="raza" value="<?= $mascota->Raza; ?>"><br>
    Edad: <input name="edad" value="<?= $mascota->Edad; ?>"><br>
    Propietario: <input name="propietario" value="<?= $mascota->Propietario; ?>"><br>
    <button type="submit">Actualizar</button>
</form>
