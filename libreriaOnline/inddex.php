<?php 
include "includes/header.php"; 
include "includes/navbar.php";
?>

<div class="container mt-5">

    <div class="text-center mb-5">
        <h1 class="fw-bold">Bienvenido a la Librería Online</h1>
        <p class="lead text-muted">
            Consulta libros, autores y envía mensajes a través del formulario de contacto.
        </p>
    </div>

    <!-- Sección con Cards -->
    <div class="row g-4">

        <!-- Libros -->
        <div class="col-md-4">
            <div class="card shadow-sm">
                <img src="assets/img/books.webp" class="card-img-top" alt="Libros">
                <div class="card-body text-center">
                    <h5 class="card-title">Libros Disponibles</h5>
                    <p class="card-text">Consulta el listado completo de libros.</p>
                    <a href="pages/libros.php" class="btn btn-primary">Ver Libros</a>
                </div>
            </div>
        </div>

        <!-- Autores -->
        <div class="col-md-4">
            <div class="card shadow-sm">
                <img src="assets/img/authors.webp" class="card-img-top" alt="Autores">
                <div class="card-body text-center">
                    <h5 class="card-title">Autores Registrados</h5>
                    <p class="card-text">Explora los autores de nuestra librería.</p>
                    <a href="pages/autores.php" class="btn btn-success">Ver Autores</a>
                </div>
            </div>
        </div>

        <!-- Contacto -->
        <div class="col-md-4">
            <div class="card shadow-sm">
                <img src="assets/img/contact.webp" class="card-img-top" alt="Contacto">
                <div class="card-body text-center">
                    <h5 class="card-title">Contáctanos</h5>
                    <p class="card-text">¿Dudas o sugerencias? ¡Escríbenos!</p>
                    <a href="pages/contacto.php" class="btn btn-warning">Ir al formulario</a>
                </div>
            </div>
        </div>

    </div>

</div>

<?php include "includes/footer.php"; ?>

