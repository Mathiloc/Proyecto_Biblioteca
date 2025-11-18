<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

require_once '../config/database.php';

try {
    // Datos para Gráfico de Estado de PCs
    $stmt1 = $pdo->query("SELECT estado, COUNT(*) as total FROM computadoras GROUP BY estado");
    $datos_estados = $stmt1->fetchAll(PDO::FETCH_ASSOC);

    // Datos para Ranking de Uso
    $stmt2 = $pdo->query("
        SELECT c.codigo_pc, COUNT(s.id) as total_usos 
        FROM sesiones s 
        JOIN computadoras c ON s.id_computadora = c.id 
        GROUP BY c.id 
        ORDER BY total_usos DESC 
        LIMIT 5
    ");
    $datos_ranking = $stmt2->fetchAll(PDO::FETCH_ASSOC);

    // Lista de Incidencias Pendientes
    $stmt3 = $pdo->query("
        SELECT i.id, c.codigo_pc, u.usuario, i.descripcion, i.fecha_hora_reporte 
        FROM incidencias i
        JOIN computadoras c ON i.id_computadora = c.id
        JOIN usuarios u ON i.id_usuario_reporta = u.id
        WHERE i.estado = 'pendiente'
        ORDER BY i.fecha_hora_reporte DESC
    ");
    $incidencias = $stmt3->fetchAll(PDO::FETCH_ASSOC);

    // Lista de PCs para el formulario
    $stmt4 = $pdo->query("SELECT id, codigo_pc FROM computadoras ORDER BY codigo_pc ASC");
    $todas_pcs = $stmt4->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Error de datos: " . $e->getMessage());
}

include('partials/header.php');
include('partials/sidebar.php');
?>

<!--Main layout-->
<main>
  <div class="container pt-4">
    <div class="d-flex justify-content-between align-items-center">
        <h1 class="h2 mb-4">Reportes e Incidencias</h1>
        <button type="button" class="btn btn-danger" data-mdb-ripple-init data-mdb-modal-init data-mdb-target="#incidenciaModal">
            <i class="fas fa-exclamation-triangle me-2"></i> Reportar Falla
        </button>
    </div>

    <!-- Gráficos -->
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card h-100">
                <div class="card-header fw-bold">Estado del Laboratorio</div>
                <div class="card-body">
                    <canvas id="chartEstados"></canvas>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card h-100">
                <div class="card-header fw-bold">Top 5 Computadoras Más Usadas</div>
                <div class="card-body">
                    <canvas id="chartRanking"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabla de Incidencias -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Incidencias Pendientes</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>PC Afectada</th>
                            <th>Reportado Por</th>
                            <th>Descripción</th>
                            <th>Fecha</th>
                            <th>Acción</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($incidencias)): ?>
                            <tr><td colspan="5" class="text-center">¡Todo funciona bien! No hay incidencias pendientes.</td></tr>
                        <?php else: ?>
                            <?php foreach ($incidencias as $inc): ?>
                            <tr>
                                <td class="fw-bold"><?php echo htmlspecialchars($inc['codigo_pc']); ?></td>
                                <td><?php echo htmlspecialchars($inc['usuario']); ?></td>
                                <td><?php echo htmlspecialchars($inc['descripcion']); ?></td>
                                <td><?php echo date('d/m/Y H:i', strtotime($inc['fecha_hora_reporte'])); ?></td>
                                <td>
                                    <a href="../controllers/incidencia_controller.php?action=resolve&id=<?php echo $inc['id']; ?>" 
                                       class="btn btn-success btn-sm" data-mdb-ripple-init
                                       onclick="return confirm('¿Marcar como resuelta? La PC volverá a estar DISPONIBLE.');">
                                        <i class="fas fa-check me-2"></i> Resolver
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
  </div>
</main>
<!--Main layout-->

<!-- Modal para reportar incidencia -->
<div class="modal fade" id="incidenciaModal" tabindex="-1" aria-labelledby="incidenciaModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form action="../controllers/incidencia_controller.php" method="POST">
        <div class="modal-header bg-danger text-white">
          <h5 class="modal-title" id="incidenciaModalLabel">Reportar Falla Técnica</h5>
          <button type="button" class="btn-close btn-close-white" data-mdb-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="action" value="create">
          
          <div class="mb-4">
            <label class="form-label" for="id_computadora">Computadora con Falla</label>
            <select class="form-select" name="id_computadora" id="id_computadora" required>
                <?php foreach ($todas_pcs as $pc): ?>
                <option value="<?php echo $pc['id']; ?>"><?php echo htmlspecialchars($pc['codigo_pc']); ?></option>
                <?php endforeach; ?>
            </select>
          </div>
          
          <div data-mdb-input-init class="form-outline mb-4">
            <textarea class="form-control" name="descripcion" id="descripcion" rows="3" required></textarea>
            <label class="form-label" for="descripcion">Descripción del Problema</label>
          </div>
          
          <div class="alert alert-warning small" role="alert">
            <i class="fas fa-info-circle me-2"></i> Al reportar, la PC pasará automáticamente a estado "Mantenimiento".
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-mdb-dismiss="modal">Cancelar</button>
          <button type="submit" class="btn btn-danger">Reportar Falla</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    // Preparar datos desde PHP
    const datosEstados = <?php echo json_encode($datos_estados); ?>;
    const datosRanking = <?php echo json_encode($datos_ranking); ?>;

    // Gráfico de Pastel (Estados)
    const ctx1 = document.getElementById('chartEstados').getContext('2d');
    new Chart(ctx1, {
        type: 'doughnut',
        data: {
            labels: datosEstados.map(d => d.estado.charAt(0).toUpperCase() + d.estado.slice(1)),
            datasets: [{
                data: datosEstados.map(d => d.total),
                backgroundColor: [
                    'rgba(25, 135, 84, 0.7)', // success
                    'rgba(255, 193, 7, 0.7)',  // warning
                    'rgba(220, 53, 69, 0.7)'   // danger
                ],
                borderColor: [
                    'rgba(25, 135, 84, 1)',
                    'rgba(255, 193, 7, 1)',
                    'rgba(220, 53, 69, 1)'
                ],
                borderWidth: 1
            }]
        }
    });

    // Gráfico de Barras (Ranking)
    const ctx2 = document.getElementById('chartRanking').getContext('2d');
    new Chart(ctx2, {
        type: 'bar',
        data: {
            labels: datosRanking.map(d => d.codigo_pc),
            datasets: [{
                label: 'Veces Utilizada',
                data: datosRanking.map(d => d.total_usos),
                backgroundColor: 'rgba(13, 110, 253, 0.7)',
                borderColor: 'rgba(13, 110, 253, 1)',
                borderWidth: 1
            }]
        },
        options: {
            scales: {
                y: { beginAtZero: true, ticks: { stepSize: 1 } }
            }
        }
    });
});
</script>

<?php include('partials/footer.php'); ?>