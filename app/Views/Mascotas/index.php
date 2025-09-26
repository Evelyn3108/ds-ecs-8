<h1 class="text-h1">Mascotas</h1>
<a href="<?= BASE_URL ?>/mascotas/crear">Agregar nueva</a>
<ul>
<?php foreach ($mascotas as $m): ?>
    <li>
        <?= $m->Nombre ?> - <?= $m->Especie ?> -   <?= $m->Raza ?> -  <?= $m->Edad ?> -  <?= $m->Propietario ?> -
        <a href="<?= BASE_URL ?>/mascotas/editar/<?= $m->Id ?>">Editar</a> | 
        <a href="<?= BASE_URL ?>/mascotas/eliminar/<?= $m->Id ?>">Eliminar</a>
    </li>
<?php endforeach; ?>
</ul>
