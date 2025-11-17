<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

require_once '../config/database.php';

// --- CONSULTAS PARA REPORTES Y GRÁFICOS ---
try {
    // 1. Datos para Gráfico de Estado de PCs (Pastel)
    $stmt1 = $pdo->query("SELECT estado, COUNT(*) as total FROM computadoras GROUP BY estado");
    $datos_estados = $stmt1->fetchAll();

    // 2. Datos para Ranking de Uso (Barras) - Top 5 PCs más usadas
    $stmt2 = $pdo->query("
        SELECT c.codigo_pc, COUNT(s.id) as total_usos 
        FROM sesiones s 
        JOIN computadoras c ON s.id_computadora = c.id 
        GROUP BY c.id 
        ORDER BY total_usos DESC 
        LIMIT 5
    ");
    $datos_ranking = $stmt2->fetchAll();

    // 3. Lista de Incidencias Pendientes
    $stmt3 = $pdo->query("
        SELECT i.id, c.codigo_pc, u.usuario, i.descripcion, i.fecha_hora_reporte 
        FROM incidencias i
        JOIN computadoras c ON i.id_computadora = c.id
        JOIN usuarios u ON i.id_usuario_reporta = u.id
        WHERE i.estado = 'pendiente'
        ORDER BY i.fecha_hora_reporte DESC
    ");
    $incidencias = $stmt3->fetchAll();

    // 4. Lista de PCs para el formulario de reporte
    $stmt4 = $pdo->query("SELECT id, codigo_pc FROM computadoras ORDER BY codigo_pc ASC");
    $todas_pcs = $stmt4->fetchAll();

} catch (PDOException $e) {
    die("Error de datos: " . $e->getMessage());
}

include('partials/header.php');
include('partials/sidebar.php');
?>

<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4" style="padding-top: 60px;">
  
  <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Reportes e Incidencias</h1>
    <button class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#incidenciaModal">
      <i class="bi bi-exclamation-triangle-fill"></i> Reportar Falla
    </button>
  </div>

  <div class="row mb-4">
    
    <div class="col-md-6">
      <div class="card shadow-sm h-100">
        <div class="card-header fw-bold">Estado del Laboratorio</div>
        <div class="card-body">
          <canvas id="chartEstados"></canvas> </div>
      </div>
    </div>

    <div class="col-md-6">
      <div class="card shadow-sm h-100">
        <div class="card-header fw-bold">Top 5 Computadoras Más Usadas</div>
        <div class="card-body">
          <canvas id="chartRanking"></canvas> </div>
      </div>
    </div>

  </div>

  <h3 class="mt-4">Incidencias Pendientes</h3>
  <div class="table-responsive">
    <table class="table table-striped">
      <thead class="table-danger">
        <tr>
          <th>PC Afectada</th>
          <th>Reportado Por</th>
          <th>Descripción del Problema</th>
          <th>Fecha</th>
          <th>Acción</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($incidencias as $inc): ?>
          <tr>
            <td class="fw-bold"><?php echo htmlspecialchars($inc['codigo_pc']); ?></td>
            <td><?php echo htmlspecialchars($inc['usuario']); ?></td>
            <td><?php echo htmlspecialchars($inc['descripcion']); ?></td>
            <td><?php echo date('d/m/Y H:i', strtotime($inc['fecha_hora_reporte'])); ?></td>
            <td>
              <a href="../controllers/incidencia_controller.php?action=resolve&id=<?php echo $inc['id']; ?>" 
                 class="btn btn-sm btn-success"
                 onclick="return confirm('¿Marcar como resuelta? La PC volverá a estar DISPONIBLE.');">
                 <i class="bi bi-check-lg"></i> Resolver
              </a>
            </td>
          </tr>
        <?php endforeach; ?>
        <?php if(empty($incidencias)): ?>
            <tr><td colspan="5" class="text-center text-muted">¡Todo funciona bien! No hay incidencias pendientes.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

</main>

<div class="modal fade" id="incidenciaModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form action="../controllers/incidencia_controller.php" method="POST">
        <div class="modal-header bg-danger text-white">
          <h5 class="modal-title">Reportar Falla Técnica</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="action" value="create">
          
          <div class="mb-3">
            <label class="form-label">Computadora con Falla</label>
            <select class="form-select" name="id_computadora" required>
                <?php foreach ($todas_pcs as $pc): ?>
                    <option value="<?php echo $pc['id']; ?>"><?php echo $pc['codigo_pc']; ?></option>
                <?php endforeach; ?>
            </select>
          </div>
          
          <div class="mb-3">
            <label class="form-label">Descripción del Problema</label>
            <textarea class="form-control" name="descripcion" rows="3" placeholder="Ej: El mouse no funciona, Pantalla azul..." required></textarea>
          </div>
          
          <div class="alert alert-warning small">
            <i class="bi bi-info-circle"></i> Al reportar, la PC pasará automáticamente a estado "Mantenimiento".
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
          <button type="submit" class="btn btn-danger">Reportar Falla</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

// 1. Preparar datos desde PHP para JS
// Convertimos los arrays de PHP a formato JSON para que JS los entienda
const datosEstados = <?php echo json_encode($datos_estados); ?>;
const datosRanking = <?php echo json_encode($datos_ranking); ?>;

// 2. Gráfico de Pastel (Estados)
const ctx1 = document.getElementById('chartEstados').getContext('2d');
new Chart(ctx1, {
    type: 'doughnut', // Tipo "Rosquilla"
    data: {
        labels: datosEstados.map(d => d.estado.toUpperCase()),
        datasets: [{
            data: datosEstados.map(d => d.total),
            backgroundColor: ['#28a745', '#ffc107', '#dc3545'], // Verde, Amarillo, Rojo
        }]
    }
});

// 3. Gráfico de Barras (Ranking)
const ctx2 = document.getElementById('chartRanking').getContext('2d');
new Chart(ctx2, {
    type: 'bar',
    data: {
        labels: datosRanking.map(d => d.codigo_pc),
        datasets: [{
            label: 'Veces Utilizada',
            data: datosRanking.map(d => d.total_usos),
            backgroundColor: '#0d6efd' // Azul Bootstrap
        }]
    },
    options: {
        scales: {
            y: { beginAtZero: true, ticks: { stepSize: 1 } }
        }
    }
});
</script>

<?php include('partials/footer.php'); ?>