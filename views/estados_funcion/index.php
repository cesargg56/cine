<?php ob_start(); ?>

<div class="page-header">

    <div>

        <h2>Estados Función</h2>

        <p>Administración</p>

    </div>

    <a
    href="index.php?action=estados_funcion_new"
    class="btn btn-primary"
    >
        Nuevo Estado
    </a>

</div>

<div class="card">

<table>

<thead>

<tr>

    <th>ID</th>
    <th>Nombre</th>
    <th>Acciones</th>

</tr>

</thead>

<tbody>

<?php foreach($estados as $e): ?>

<tr>

    <td><?= $e['id_estado_funcion'] ?></td>

    <td><?= $e['nombre'] ?></td>

    <td>

        <a
        class="btn btn-primary"
        href="
        index.php?action=estados_funcion_edit&id=
        <?= $e['id_estado_funcion'] ?>
        "
        >
            Editar
        </a>

        <form
        method="POST"
        action="index.php?action=estados_funcion_delete"
        style="display:inline;"
        >

            <input
            type="hidden"
            name="id"
            value="<?= $e['id_estado_funcion'] ?>"
            >

            <button
            class="btn btn-outline"
            type="submit"
            >
                Eliminar
            </button>

        </form>

    </td>

</tr>

<?php endforeach; ?>

</tbody>

</table>

</div>

<?php
$content = ob_get_clean();
include __DIR__ . '/../../assets/layout/layout.php';
?>