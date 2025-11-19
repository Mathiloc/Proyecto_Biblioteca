<?php
session_start();
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login - Sistema Biblioteca</title>
  
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" />
  <!-- Google Fonts Roboto -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700;900&display=swap" />
  <!-- MDB -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/7.3.0/mdb.min.css" />

  <style>
    body {
      overflow: hidden; /* Evita que el fondo se desborde */
    }
    body::before {
      content: "";
      position: fixed;
      top: 0;
      left: 0;
      width: 100vw;
      height: 100vh;
      background-image: url('assets/img/fondo.png');       background-size: cover;
      background-position: center;
      background-repeat: no-repeat;
      opacity: 0.5; /* Opacidad del fondo */
      z-index: -1; /* Pone el fondo detrás del contenido */
    }
    .login-container {
      display: flex;
      align-items: center;
      justify-content: center;
      min-height: 100vh;
    }
    .login-card {
      background: hsla(0, 0%, 100%, 0.8); /* Fondo de la tarjeta con transparencia */
      backdrop-filter: blur(10px); /* Efecto de desenfoque para el fondo de la tarjeta */
    }
  </style>
</head>
<body>

  <div class="login-container">
    <div class="card login-card shadow-5-strong" style="width: 25rem;">
      <div class="card-body p-5 text-center">
        
        <i class="fas fa-book-open fa-3x text-primary mb-4"></i>
        <h3 class="mb-3">Biblioteca C.T.</h3>
        <p class="mb-4 text-muted">Por favor, inicia sesión</p>

        <form action="controllers/auth_controller.php" method="POST">
          
          <!-- Email input -->
          <div data-mdb-input-init class="form-outline mb-4">
            <input type="text" id="usuario" name="usuario" class="form-control" required />
            <label class="form-label" for="usuario">Usuario</label>
          </div>

          <!-- Password input -->
          <div data-mdb-input-init class="form-outline mb-4">
            <input type="password" id="password" name="password" class="form-control" required />
            <label class="form-label" for="password">Contraseña</label>
          </div>

          <!-- Submit button -->
          <button data-mdb-ripple-init type="submit" class="btn btn-primary btn-block mb-4">
            Entrar
          </button>

        </form>
        
        <?php
        // Mostrar mensaje de error si existe
        if (isset($_SESSION['error_message'])) {
            echo '<div class="alert alert-danger mt-3" role="alert">' . htmlspecialchars($_SESSION['error_message']) . '</div>';
            unset($_SESSION['error_message']);
        }
        ?>

      </div>
    </div>
  </div>

  <!-- MDB -->
  <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/7.3.0/mdb.umd.min.js"></script>
</body>
</html>