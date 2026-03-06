<?php
require_once "Database.php";

$db = new Database();
$conn = $db->connect();
$id = $_POST['id'];

$stmt = $conn->prepare("SELECT imagen FROM acurate WHERE id = :id");
$stmt->bindParam(':id', $id);
$stmt->execute();
$registro = $stmt->fetch(PDO::FETCH_ASSOC);

if ($registro) {


    $rutaImagen = __DIR__ . "/../../img/" . $registro['imagen'];

    if (file_exists($rutaImagen)) {
        unlink($rutaImagen);
    } else {
        
    }
}

$sql = "DELETE FROM acurate WHERE id = :id";
$stmt = $conn->prepare($sql);
$stmt->bindParam(':id', $id);
$stmt->execute();

header("Location: admin.php");
exit();
?>
