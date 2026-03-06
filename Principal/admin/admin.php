<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Servicios</title>
    <link rel="stylesheet" href="../css/bootstrap.min.css">
</head>
<body>

<header class="bg-white border-bottom shadow-sm">
    <nav class="navbar navbar-expand-lg navbar-light container py-2">
      <a class="navbar-brand d-flex align-items-center" href="#">
        <img src="../../img/PP.png" alt="Logo" width="60" class="me-2">
        <span class="fw-bold text-primary">Acurate</span>
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="menuNav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="nav-link active text-primary fw-semibold" href="../../index.html">Inicio</a></li>
          <li class="nav-item"><a class="nav-link text-dark" href="../servicios.php">Servicio</a></li>
          <li class="nav-item"><a class="nav-link text-dark" href="#">Admin</a></li>
          <li class="nav-item"><a class="nav-link text-dark" href="../contactos.html">Contactos</a></li>
        </ul>
      </div>
    </nav>
</header>

<div class="container mt-5 text-center">
    <h2 class="mb-4">AGREGAR SERVICIO</h2>
    <button type="button" class="btn btn-primary btn-lg" data-bs-toggle="modal" data-bs-target="#formModal">
        Agregar Nuevo 
    </button>
</div>

<!-- MODAL AGREGAR -->
<div class="modal fade" id="formModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content shadow-lg rounded-4">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">Registro de Servicios</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <form method="POST" action="guardar.php" enctype="multipart/form-data">

                    <label>Nombre</label>
                    <input type="text" class="form-control" name="nombre" required><br>

                    <label>Descripción</label>
                    <input type="text" class="form-control" name="descripcion" required><br>

                    <!-- NUEVO SISTEMA DE SUBIR IMAGEN CON CUADRO DE NOMBRE -->
                    <label class="form-label">Imagen</label>

                    <!-- CUADRO QUE MUESTRA EL NOMBRE DEL ARCHIVO -->
                    <input type="text" id="nombreImagen" class="form-control mb-2" 
                        placeholder="No se ha seleccionado archivo" readonly>

                    <!-- BOTÓN SUBIR IMAGEN -->
                    <label class="btn btn-primary w-100">
                        Subir imagen
                        <input type="file" name="imagen" accept="image/*" class="d-none" 
                            required onchange="mostrarNombre(this)">
                    </label>

                    <br><br>

                    <input type="submit" class="btn btn-primary w-100" value="Guardar">
                </form>
            </div>
        </div>
    </div>
</div>

<!-- TABLA -->
<div class="card shadow mb-4 mt-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Lista de Servicios</h6>
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table class="table text-center">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nombre</th>
                        <th>Descripción</th>
                        <th>Imagen</th>
                        <th>Acción</th>
                    </tr>
                </thead>

                <tbody>
                <?php 
                    require_once "Database.php";
                    $db = new Database();
                    $conn = $db->connect();

                    $stmt = $conn->query("SELECT * FROM acurate");
                    $servicios = $stmt->fetchAll(PDO::FETCH_ASSOC);

                    $contador = 0;
                    foreach($servicios as $data){
                        $contador++;
                ?>
                <tr>
                    <td><?= $contador ?></td>
                    <td><?= $data['nombre'] ?></td>
                    <td><?= $data['descripcion'] ?></td>
                    
                    <td>
                        <img src="../../img/<?= $data['imagen'] ?>" width="80" height="80" class="rounded shadow-sm" style="object-fit: cover;">
                    </td>

                    <td>
                        <!-- BOTÓN EDITAR -->
                        <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#editar<?= $data['id'] ?>">
                            Editar
                        </button>

                        <!-- BOTÓN ELIMINAR -->
                        <form action="eliminar.php" method="POST" class="d-inline">
                            <input type="hidden" name="id" value="<?= $data['id'] ?>">
                            <button type="submit" class="btn btn-danger btn-sm">
                                Eliminar
                            </button>
                        </form>

                    </td>
                </tr>

                <!-- MODAL EDITAR -->
                <div class="modal fade" id="editar<?= $data['id'] ?>" tabindex="-1">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content shadow-lg rounded-4">
                            <div class="modal-header bg-primary text-white">
                                <h5 class="modal-title">Editar Servicio</h5>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                            </div>

                            <div class="modal-body">
                                <form action="editar.php" method="POST" enctype="multipart/form-data">

                                    <input type="hidden" name="id" value="<?= $data['id'] ?>">

                                    <label>Nombre</label>
                                    <input type="text" class="form-control" name="nombre" value="<?= $data['nombre'] ?>" required><br>

                                    <label>Descripción</label>
                                    <input type="text" class="form-control" name="descripcion" value="<?= $data['descripcion'] ?>" required><br>

                                    <label>Imagen Actual</label><br>
                                    <img src="../../img/<?= $data['imagen'] ?>" width="100" class="rounded mb-3"><br>

                                    <!-- BOTÓN SUBIR NUEVA IMAGEN (SIN CAMBIOS) -->
                                    <label class="form-label">Nueva Imagen (Opcional)</label>
                                    <label class="btn btn-primary w-100">
                                        Subir nueva imagen
                                        <input type="file" name="imagenNueva" accept="image/*" class="d-none">
                                    </label>
                                    <br><br>

                                    <input type="submit" class="btn btn-primary w-100" value="Actualizar">
                                </form>
                            </div>

                        </div>
                    </div>
                </div>

                <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<footer class="bg-light text-center py-3 border-top">
    <p class="mb-0 text-secondary">&copy; 2025 ACURATE. Todos los derechos reservados.</p>
</footer>

<script>
function mostrarNombre(input) {
    document.getElementById("nombreImagen").value =
        input.files.length > 0 ? input.files[0].name : "No se ha seleccionado archivo";
}
</script>

<script src="../js/bootstrap.bundle.min.js"></script>
</body>
</html>
