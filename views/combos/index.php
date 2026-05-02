<!-- views/combos/index.php -->

<?php ob_start(); ?>

<div class="page-header">

    <div>

        <h2>Combos</h2>

        <p>Listado de combos</p>

    </div>

    <a
    href="index.php?action=combos_new"
    class="btn btn-primary"
    >
        Nuevo Combo
    </a>

</div>

<div class="card">

<table>

    <thead>

        <tr>

            <th>ID</th>
            <th>Nombre</th>
            <th>Precio</th>
            <th>Acciones</th>

        </tr>

    </thead>

    <tbody>

    <?php foreach($combos as $combo): ?>

    <tr>

        <td>
            <?= $combo['id_combo'] ?>
        </td>

        <td>
            <?= $combo['nombre'] ?>
        </td>

        <td>
            Q<?= number_format($combo['precio'],2) ?>
        </td>

        <td>

            <a
            class="btn btn-outline"
            href="
            index.php?action=combos_edit&id=
            <?= $combo['id_combo'] ?>
            "
            >
                Editar
            </a>

            <a
            class="btn btn-primary"
            href="
            index.php?action=combos_detalle&id=
            <?= $combo['id_combo'] ?>
            "
            >
                Ver
            </a>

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