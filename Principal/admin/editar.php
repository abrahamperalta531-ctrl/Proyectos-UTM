<?php
require_once "Database.php";

$db = new Database();
$conn = $db->connect();

$id = $_POST['id'];
$nombre = $_POST['nombre'];
$descripcion = $_POST['descripcion'];

// Recuperar la imagen actual desde la BD por si no se elige una nueva
$stmt = $conn->prepare("SELECT imagen FROM acurate WHERE id = ?");
$stmt->execute([$id]);
$data = $stmt->fetch(PDO::FETCH_ASSOC);
$imagenActual = $data['imagen'];

$imagenFinal = $imagenActual;

// Si el usuario sube una nueva imagen
if (!empty($_FILES['imagenNueva']['name'])) {

    $tmpFile = $_FILES['imagenNueva']['tmp_name'];
    $imgName = time() . "_" . $_FILES['imagenNueva']['name'];
    
    $uploadPath = "../../img/" . $imgName;

    if (move_uploaded_file($tmpFile, $uploadPath)) {
        $imagenFinal = $imgName;
    } else {
        echo "Error: No se pudo actualizar la imagen.";
        exit;
    }
}

$sql = "UPDATE acurate SET nombre=?, descripcion=?, imagen=? WHERE id=?";
$stmtUpdate = $conn->prepare($sql);
$stmtUpdate->execute([$nombre, $descripcion, $imagenFinal, $id]);

header("Location: admin.php");
exit;
?>
