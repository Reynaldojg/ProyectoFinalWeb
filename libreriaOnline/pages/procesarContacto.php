<?php
require_once "../config/db.php";

// Validar que se haya enviado el formulario
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nombre = $_POST["nombre"];
    $correo = $_POST["correo"];
    $asunto = $_POST["asunto"];
    $comentario = $_POST["comentario"];

    try {
        // Insertar en la base de datos
        $query = $pdo->prepare("
            INSERT INTO contacto (fecha, correo, nombre, asunto, comentario)
            VALUES (NOW(), :correo, :nombre, :asunto, :comentario)
        ");

        $query->execute([
            ":correo" => $correo,
            ":nombre" => $nombre,
            ":asunto" => $asunto,
            ":comentario" => $comentario
        ]);

        // Mensaje de éxito
        echo "
            <script>
                alert('Mensaje enviado correctamente.');
                window.location.href = 'contacto.php';
            </script>
        ";

    } catch (PDOException $e) {
        echo "Error al enviar mensaje: " . $e->getMessage();
    }

} else {
    echo "Método no permitido.";
}
?>
