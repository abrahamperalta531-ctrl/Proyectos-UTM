<?php
require_once "Database.php";

$db = new Database();
$conn = $db->connect();

$nombre = $_POST['nombre'];
$descripcion = $_POST['descripcion'];

if(isset($_FILES['imagen']) && $_FILES['imagen']['error'] == 0){

    $nombreImagen = time() . "_" . $_FILES['imagen']['name'];
    $rutaDestino = "../../img/" . $nombreImagen;

    if(move_uploaded_file($_FILES['imagen']['tmp_name'], $rutaDestino)){
        
        $sql = "INSERT INTO acurate (nombre, descripcion, imagen) 
                VALUES ('$nombre', '$descripcion', '$nombreImagen')";
        $conn->exec($sql);

        header("Location: admin.php");
        exit();

    } else {
        echo "Error: No se pudo subir la imagen.";
    }
} else {
    echo "No se envió ninguna imagen.";
}
?>

