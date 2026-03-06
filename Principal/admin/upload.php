<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nombre = $_POST['nombre'];
    $descripcion = $_POST['descripcion'];
    $imagen = $_FILES['imagen'];

    $directorio = "../img/";
    $rutaArchivo = $directorio . basename($imagen["name"]);

    if (move_uploaded_file($imagen["tmp_name"], $rutaArchivo)) {
        echo "<h2>Trabajo subido correctamente </h2>";
        echo "<a href='nosotros.html'>Volver</a>";
    } else {
        echo "Error al subir la imagen.";
    }
}
?>
