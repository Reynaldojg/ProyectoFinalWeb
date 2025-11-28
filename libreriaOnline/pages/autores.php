<?php 
include "../includes/header.php"; 
include "../includes/navbar.php";
require_once "../config/db.php";
?>

<div class="container mt-5">

    <h2 class="mb-4 text-center fw-bold">Listado de Autores</h2>

    <?php
    try {
        $query = $pdo->query("SELECT * FROM autores");
        $autores = $query->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        echo "<div class='alert alert-danger'>Error al obtener autores: " . $e->getMessage() . "</div>";
    }
    ?>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>ID Autor</th>
                <th>Apellido</th>
                <th>Nombre</th>
                <th>Teléfono</th>
                <th>Dirección</th>
                <th>Ciudad</th>
                <th>Estado</th>
                <th>País</th>
                <th>Código Postal</th>
            </tr>
        </thead>

        <tbody>
            <?php if (!empty($autores)): ?>
                <?php foreach ($autores as $autor): ?>
                    <tr>
                        <td><?= $autor['id_autor'] ?></td>
                        <td><?= $autor['apellido'] ?></td>
                        <td><?= $autor['nombre'] ?></td>
                        <td><?= $autor['telefono'] ?></td>
                        <td><?= $autor['direccion'] ?></td>
                        <td><?= $autor['ciudad'] ?></td>
                        <td><?= $autor['estado'] ?></td>
                        <td><?= $autor['pais'] ?></td>
                        <td><?= $autor['cod_postal'] ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="9" class="text-center text-muted">No hay autores registrados.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

</div>

<?php include "../includes/footer.php"; ?>
