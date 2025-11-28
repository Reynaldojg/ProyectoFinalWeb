<?php 
include "../includes/header.php"; 
include "../includes/navbar.php";
?>

<div class="container mt-5">

    <h2 class="mb-4 text-center fw-bold">Formulario de Contacto</h2>

    <div class="row justify-content-center">
        <div class="col-md-6">

            <form action="procesarContacto.php" method="POST" class="card p-4 shadow-sm">

                <div class="mb-3">
                    <label class="form-label">Nombre completo</label>
                    <input type="text" name="nombre" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Correo electrónico</label>
                    <input type="email" name="correo" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Asunto</label>
                    <input type="text" name="asunto" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Comentario</label>
                    <textarea name="comentario" rows="4" class="form-control" required></textarea>
                </div>

                <button type="submit" class="btn btn-primary w-100">Enviar mensaje</button>

            </form>

        </div>
    </div>

</div>

<?php include "../includes/footer.php"; ?>
