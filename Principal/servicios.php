<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Servicios</title>
  <link href="css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-white text-dark">

  <header class="bg-white border-bottom shadow-sm">
    <nav class="navbar navbar-expand-lg navbar-light container py-2">
      <a class="navbar-brand d-flex align-items-center" href="#">
        <img src="../img/PP.png" alt="Logo" width="60" class="me-2">
        <span class="fw-bold text-primary">Acurate</span>
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuNav">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="menuNav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="nav-link active text-primary fw-semibold" href="../index.html">Inicio</a></li>
          <li class="nav-item"><a class="nav-link text-dark" href="servicios.php">Servicio</a></li>
          <li class="nav-item"><a class="nav-link text-dark" href="admin/admin.php">Admin</a></li>
          <li class="nav-item"><a class="nav-link text-dark" href="contactos.html">Contactos</a></li>
        </ul>
      </div>
    </nav>
  </header>

  <main class="container py-5">
    <h1 class="text-center text-primary mb-4">Servicios</h1>
    <p class="text-center text-secondary mb-5">
      Contamos con una variedad de servicios en nuestra empresa, solo tienes que contactarnos para
      más información sobre lo que ofrecemos.
    </p>

    <div class="text-center mb-4">
      <h2 class="text-primary fw-bold">TRABAJOS REALIZADOS POR LA COMUNIDAD</h2>
    </div>

    <?php
      require_once "admin/Database.php";
      $db = new Database();
      $conn = $db->connect();
      $stmt = $conn->query("SELECT * FROM acurate ORDER BY id DESC");
    ?>

    <div class="row row-cols-1 row-cols-md-3 g-4 text-center">
      <?php while ($servicio = $stmt->fetch(PDO::FETCH_ASSOC)) { ?>
        <div class="col d-flex flex-column align-items-center">
          <img src="<?php echo '../img/' . $servicio['imagen']; ?>" 
               class="img-fluid rounded shadow-sm w-100"
               style="object-fit: cover; height: 260px;">
          
          <h5 class="mt-3 text-primary">
            <?php echo $servicio['nombre']; ?>
          </h5>

          <p class="text-secondary">
            <?php echo $servicio['descripcion']; ?>
          </p>
        </div>
      <?php } ?>
    </div>
  </main>

  <footer class="bg-light text-center py-3 mt-auto border-top">
    <small>&copy; 2025 ACURATE. Todos los derechos reservados.</small>
  </footer>

  <script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>
