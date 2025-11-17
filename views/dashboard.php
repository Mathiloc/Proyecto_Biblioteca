<?php

session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}


require_once '../config/database.php';


include('partials/header.php');
include('partials/sidebar.php');


try {
    // Contar PCs Disponibles
    $stmt1 = $pdo->query("SELECT COUNT(*) as total FROM computadoras WHERE estado = 'disponible'");
    $pc_disponibles = $stmt1->fetch()['total'];

    // Contar PCs Ocupadas
    $stmt2 = $pdo->query("SELECT COUNT(*) as total FROM computadoras WHERE estado = 'ocupada'");
    $pc_ocupadas = $stmt2->fetch()['total'];

    // Contar PCs en Mantenimiento
    $stmt3 = $pdo->query("SELECT COUNT(*) as total FROM computadoras WHERE estado = 'mantenimiento'");
    $pc_mantenimiento = $stmt3->fetch()['total'];
    
    // Contar Sesiones Totales Hoy (Opcional: un dato interesante)
    $hoy = date('Y-m-d');
    $stmt4 = $pdo->prepare("SELECT COUNT(*) as total FROM sesiones WHERE DATE(fecha_hora_inicio) = ?");
    $stmt4->execute([$hoy]);
    $sesiones_hoy = $stmt4->fetch()['total'];

} catch (PDOException $e) {
    $pc_disponibles = 0; $pc_ocupadas = 0; $pc_mantenimiento = 0; $sesiones_hoy = 0;
}
?>

<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4" style="padding-top: 60px;">
  
  <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Dashboard Principal</h1>
    <p class="text-muted">Bienvenido, <?php echo htmlspecialchars($_SESSION['user_nombre']); ?></p>
  </div>

  <div class="row">
    
    <div class="col-lg-3 col-md-6 mb-4">
      <div class="card text-white bg-success shadow h-100">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-center">
            <div>
                <h6 class="card-title mb-0">PCs Disponibles</h6>
                <h1 class="display-4 fw-bold mb-0"><?php echo $pc_disponibles; ?></h1>
            </div>
            <i class="bi bi-pc-display fs-1 opacity-50"></i>
          </div>
        </div>
        <div class="card-footer bg-transparent border-0">
            <a href="gestion_sesiones.php" class="text-white text-decoration-none small">Iniciar Sesión <i class="bi bi-arrow-right"></i></a>
        </div>
      </div>
    </div>

    <div class="col-lg-3 col-md-6 mb-4">
      <div class="card text-white bg-primary shadow h-100">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-center">
            <div>
                <h6 class="card-title mb-0">En Uso</h6>
                <h1 class="display-4 fw-bold mb-0"><?php echo $pc_ocupadas; ?></h1>
            </div>
            <i class="bi bi-keyboard fs-1 opacity-50"></i>
          </div>
        </div>
        <div class="card-footer bg-transparent border-0">
            <a href="gestion_sesiones.php" class="text-white text-decoration-none small">Ver Detalles <i class="bi bi-arrow-right"></i></a>
        </div>
      </div>
    </div>

    <div class="col-lg-3 col-md-6 mb-4">
      <div class="card text-white bg-warning shadow h-100">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-center">
            <div>
                <h6 class="card-title mb-0 text-dark">Mantenimiento</h6>
                <h1 class="display-4 fw-bold mb-0 text-dark"><?php echo $pc_mantenimiento; ?></h1>
            </div>
            <i class="bi bi-tools fs-1 opacity-50 text-dark"></i>
          </div>
        </div>
        <div class="card-footer bg-transparent border-0">
            <a href="gestion_computadoras.php" class="text-dark text-decoration-none small">Gestionar <i class="bi bi-arrow-right"></i></a>
        </div>
      </div>
    </div>

    <div class="col-lg-3 col-md-6 mb-4">
      <div class="card text-white bg-info shadow h-100">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-center">
            <div>
                <h6 class="card-title mb-0">Sesiones Hoy</h6>
                <h1 class="display-4 fw-bold mb-0"><?php echo $sesiones_hoy; ?></h1>
            </div>
            <i class="bi bi-clock-history fs-1 opacity-50"></i>
          </div>
        </div>
        <div class="card-footer bg-transparent border-0">
            <small class="text-white">Actividad diaria</small>
        </div>
      </div>
    </div>
    
  </div> 

  <div class="row mt-4">
    <div class="col-12">
        <div class="card shadow-sm">
            <div class="card-header">
                Acciones Rápidas
            </div>
            <div class="card-body">
                <a href="gestion_sesiones.php" class="btn btn-outline-primary me-2">
                    <i class="bi bi-play-circle"></i> Registrar Uso
                </a>
                <a href="gestion_estudiantes.php" class="btn btn-outline-secondary me-2">
                    <i class="bi bi-person-plus"></i> Nuevo Estudiante
                </a>
                <a href="reportes.php" class="btn btn-outline-success">
                    <i class="bi bi-exclamation-triangle"></i> Reportar Incidencia
                </a>
            </div>
        </div>
    </div>
  </div>

</main>

<?php
// 3. Incluir el Footer
include('partials/footer.php');
?>