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
    $stmt1 = $pdo->query("SELECT COUNT(*) as total FROM computadoras WHERE estado = 'disponible'");
    $pc_disponibles = $stmt1->fetch()['total'];

    $stmt2 = $pdo->query("SELECT COUNT(*) as total FROM computadoras WHERE estado = 'ocupada'");
    $pc_ocupadas = $stmt2->fetch()['total'];

    $stmt3 = $pdo->query("SELECT COUNT(*) as total FROM computadoras WHERE estado = 'mantenimiento'");
    $pc_mantenimiento = $stmt3->fetch()['total'];
    
    $hoy = date('Y-m-d');
    $stmt4 = $pdo->prepare("SELECT COUNT(*) as total FROM sesiones WHERE DATE(fecha_hora_inicio) = ?");
    $stmt4->execute([$hoy]);
    $sesiones_hoy = $stmt4->fetch()['total'];

    // Nuevos datos para gráficos
    $stmt_carreras = $pdo->query("
        SELECT e.carrera, COUNT(s.id) as total_sesiones
        FROM sesiones s
        JOIN estudiantes e ON s.id_estudiante = e.id
        GROUP BY e.carrera
        ORDER BY total_sesiones DESC
        LIMIT 5
    ");
    $top_carreras = $stmt_carreras->fetchAll(PDO::FETCH_ASSOC);

    $stmt_sesiones_diarias = $pdo->query("
        SELECT DATE(fecha_hora_inicio) as fecha, COUNT(id) as total
        FROM sesiones
        WHERE fecha_hora_inicio >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
        GROUP BY fecha
        ORDER BY fecha ASC
    ");
    $sesiones_diarias = $stmt_sesiones_diarias->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    $pc_disponibles = $pc_ocupadas = $pc_mantenimiento = $sesiones_hoy = 0;
    $top_carreras = [];
    $sesiones_diarias = [];
    $error_db = "Error al conectar con la base de datos: " . $e->getMessage();
}
?>

<!--Main layout-->
<main>
  <div class="container pt-4">
    <h1 class="h2 mb-4">Dashboard</h1>

    <?php if (isset($error_db)): ?>
        <div class="alert alert-danger"><?php echo $error_db; ?></div>
    <?php endif; ?>

    <!-- Section: Tarjetas de Estado -->
    <section class="mb-4">
      <div class="row">
        <div class="col-xl-3 col-sm-6 col-12 mb-4">
          <div class="card bg-success text-white h-100">
            <div class="card-body d-flex justify-content-between align-items-center">
              <div>
                <p class="mb-0 text-uppercase fw-bold">Disponibles</p>
                <h3 class="mb-0"><?php echo $pc_disponibles; ?></h3>
              </div>
              <i class="fas fa-desktop fa-3x"></i>
            </div>
          </div>
        </div>
        <div class="col-xl-3 col-sm-6 col-12 mb-4">
          <div class="card bg-primary text-white h-100">
            <div class="card-body d-flex justify-content-between align-items-center">
              <div>
                <p class="mb-0 text-uppercase fw-bold">En Uso</p>
                <h3 class="mb-0"><?php echo $pc_ocupadas; ?></h3>
              </div>
              <i class="fas fa-keyboard fa-3x"></i>
            </div>
          </div>
        </div>
        <div class="col-xl-3 col-sm-6 col-12 mb-4">
          <div class="card bg-warning text-dark h-100">
            <div class="card-body d-flex justify-content-between align-items-center">
              <div>
                <p class="mb-0 text-uppercase fw-bold">Mantenimiento</p>
                <h3 class="mb-0"><?php echo $pc_mantenimiento; ?></h3>
              </div>
              <i class="fas fa-tools fa-3x"></i>
            </div>
          </div>
        </div>
        <div class="col-xl-3 col-sm-6 col-12 mb-4">
          <div class="card bg-info text-white h-100">
            <div class="card-body d-flex justify-content-between align-items-center">
              <div>
                <p class="mb-0 text-uppercase fw-bold">Sesiones Hoy</p>
                <h3 class="mb-0"><?php echo $sesiones_hoy; ?></h3>
              </div>
              <i class="fas fa-history fa-3x"></i>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Section: Gráficos -->
    <section class="mb-4">
        <div class="row">
            <div class="col-lg-7 mb-4">
                <div class="card h-100">
                    <div class="card-header fw-bold">Sesiones por Día (Últimos 7 Días)</div>
                    <div class="card-body">
                        <canvas id="sesionesDiariasChart"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-lg-5 mb-4">
                <div class="card h-100">
                    <div class="card-header fw-bold">Top 5 Carreras con Más Sesiones</div>
                    <div class="card-body">
                        <canvas id="topCarrerasChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Floating Action Button Menu -->
    <div class="fab-container">
        <button class="fab-main-button btn btn-primary btn-lg btn-floating">
            <i class="fas fa-bolt"></i>
        </button>
        <div class="fab-options">
            <a href="reportes.php" class="btn btn-danger btn-floating" role="button" title="Reportar Incidencia">
                <i class="fas fa-exclamation-triangle"></i>
            </a>
            <a href="gestion_estudiantes.php" class="btn btn-info btn-floating" role="button" title="Nuevo Estudiante">
                <i class="fas fa-user-plus"></i>
            </a>
            <a href="gestion_sesiones.php" class="btn btn-success btn-floating" role="button" title="Registrar Uso">
                <i class="fas fa-play-circle"></i>
            </a>
        </div>
    </div>
  </div>
</main>
<!--Main layout-->

<style>
.fab-container {
    position: fixed;
    bottom: 25px;
    right: 25px;
    z-index: 1050;
    display: flex;
    flex-direction: column-reverse;
    align-items: center;
}

.fab-main-button {
    box-shadow: 0 4px 12px rgba(0,0,0,0.3);
}

.fab-options {
    display: flex;
    flex-direction: column-reverse;
    align-items: center;
    margin-bottom: 15px;
    transform: scale(0);
    transform-origin: bottom center;
    transition: transform 0.2s cubic-bezier(0.4, 0, 0.2, 1);
}

.fab-container.active .fab-options {
    transform: scale(1);
}

.fab-options .btn {
    margin-top: 10px;
    opacity: 0;
    transition: opacity 0.2s;
}

.fab-container.active .fab-options .btn {
    opacity: 1;
}
</style>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    // FAB Menu
    const fabContainer = document.querySelector('.fab-container');
    const fabMainButton = document.querySelector('.fab-main-button');
    if (fabMainButton) {
        fabMainButton.addEventListener('click', function() {
            fabContainer.classList.toggle('active');
        });
    }

    // Datos desde PHP
    const topCarrerasData = <?php echo json_encode($top_carreras); ?>;
    const sesionesDiariasData = <?php echo json_encode($sesiones_diarias); ?>;

    // Gráfico de Barras: Top Carreras
    const ctxCarreras = document.getElementById('topCarrerasChart').getContext('2d');
    new Chart(ctxCarreras, {
        type: 'bar',
        data: {
            labels: topCarrerasData.map(d => d.carrera),
            datasets: [{
                label: 'Nº de Sesiones',
                data: topCarrerasData.map(d => d.total_sesiones),
                backgroundColor: 'rgba(13, 110, 253, 0.7)',
                borderColor: 'rgba(13, 110, 253, 1)',
                borderWidth: 1
            }]
        },
        options: {
            indexAxis: 'y',
            scales: {
                x: { beginAtZero: true, ticks: { stepSize: 1 } }
            },
            plugins: {
                legend: { display: false }
            }
        }
    });

    // Gráfico de Líneas: Sesiones Diarias
    const ctxSesiones = document.getElementById('sesionesDiariasChart').getContext('2d');
    new Chart(ctxSesiones, {
        type: 'line',
        data: {
            labels: sesionesDiariasData.map(d => new Date(d.fecha).toLocaleDateString('es-ES', { day: 'numeric', month: 'short' })),
            datasets: [{
                label: 'Sesiones',
                data: sesionesDiariasData.map(d => d.total),
                backgroundColor: 'rgba(25, 135, 84, 0.2)',
                borderColor: 'rgba(25, 135, 84, 1)',
                borderWidth: 2,
                fill: true,
                tension: 0.3
            }]
        },
        options: {
            scales: {
                y: { beginAtZero: true, ticks: { stepSize: 1 } }
            },
            plugins: {
                legend: { display: false }
            }
        }
    });
});
</script>

<?php
include('partials/footer.php');
?>