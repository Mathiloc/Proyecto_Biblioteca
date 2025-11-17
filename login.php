<?php
session_start(); // Iniciar sesión para manejar mensajes de error
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login - Sistema Biblioteca</title>
  
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

  <style>
    body {
      display: flex;
      align-items: center;
      justify-content: center;
      min-height: 100vh;
      background-color: #f8f9fa;
    }
    .login-card {
      max-width: 400px;
      width: 100%;
    }
  </style>
</head>
<body class="text-center">

  <div class="card login-card shadow-sm">
    <div class="card-body p-5">
      
      <i class="bi bi-book-half fs-1 text-primary"></i>
      <h1 class="h3 mb-3 fw-normal">Biblioteca C.T.</h1>
      <p class="mb-4">Por favor, inicia sesión</p>

      <form action="controllers/auth_controller.php" method="POST">
        
        <div class="form-floating mb-3">
          <input type="text" class="form-control" id="usuario" name="usuario" placeholder="admin" required>
          <label for="usuario">Usuario</label>
        </div>
        
        <div class="form-floating mb-3">
          <input type="password" class="form-control" id="password" name="password" placeholder="Contraseña" required>
          <label for="password">Contraseña</label>
        </div>

        <button class="w-100 btn btn-lg btn-primary" type="submit">Entrar</button>
      </form>
      <?php
      // Mostrar mensaje de error si existe
      if (isset($_SESSION['error_message'])) {
          echo '<div class="alert alert-danger mt-3" role="alert">' . $_SESSION['error_message'] . '</div>';
          // Limpiar el mensaje después de mostrarlo
          unset($_SESSION['error_message']);
      }
      ?>

    </div>
  </div>

</body>
</html>