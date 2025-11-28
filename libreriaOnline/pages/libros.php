<?php 
include "../includes/header.php"; 
include "../includes/navbar.php";
require_once "../config/db.php";
?>

<div class="container mt-5">

    <h2 class="mb-4 text-center fw-bold">Listado de Libros</h2>

    <?php
    try {
        $query = $pdo->query("SELECT * FROM libros");
        $libros = $query->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        echo "<div class='alert alert-danger'>Error al obtener libros: " . $e->getMessage() . "</div>";
    }
    ?>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Título</th>
                <th>ISBN</th>
                <th>Año</th>
                <th>Precio</th>
                <th>ID Autor</th>
            </tr>
        </thead>

        <tbody>
            <?php if (!empty($libros)): ?>
                <?php foreach ($libros as $libro): ?>
                    <tr>
                        <td><?= $libro['id_libro'] ?></td>
                        <td><?= $libro['titulo'] ?></td>
                        <td><?= $libro['isbn'] ?></td>
                        <td><?= $libro['anio'] ?></td>
                        <td><?= $libro['precio'] ?></td>
                        <td><?= $libro['id_autor'] ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6" class="text-center text-muted">No hay libros registrados.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include "../includes/footer.php"; ?>
