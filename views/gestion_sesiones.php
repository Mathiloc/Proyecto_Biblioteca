<?php
// --- INICIO DEL GUARDIA DE SEGURIDAD ---
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}
// --- FIN DEL GUARDIA DE SEGURIDAD ---

require_once '../config/database.php';

// --- LÓGICA DE CONSULTA (READ) ---
try {
    // 1. Obtener Estudiantes (para el dropdown)
    $stmt_est = $pdo->query("SELECT id, codigo, nombres, apellidos FROM estudiantes ORDER BY apellidos ASC");
    $estudiantes = $stmt_est->fetchAll();

    // 2. Obtener Computadoras DISPONIBLES (para el dropdown)
    $stmt_pc = $pdo->query("SELECT id, codigo_pc FROM computadoras WHERE estado = 'disponible' ORDER BY codigo_pc ASC");
    $computadoras_disponibles = $stmt_pc->fetchAll();

    // 3. Obtener Sesiones ACTIVAS (para la tabla)
    // Usamos JOIN para obtener los nombres, no solo los IDs
    $sql_sesiones = "
        SELECT 
            sesiones.id,
            estudiantes.nombres,
            estudiantes.apellidos,
            computadoras.codigo_pc,
            sesiones.fecha_hora_inicio,
            sesiones.proposito
        FROM sesiones
        JOIN estudiantes ON sesiones.id_estudiante = estudiantes.id
        JOIN computadoras ON sesiones.id_computadora = computadoras.id
        WHERE sesiones.fecha_hora_fin IS NULL
        ORDER BY sesiones.fecha_hora_inicio ASC
    ";
    $stmt_sesiones = $pdo->query($sql_sesiones);
    $sesiones_activas = $stmt_sesiones->fetchAll();

} catch (PDOException $e) {
    echo "Error al cargar datos de sesión: " . $e->getMessage();
    die();
}

// 1. Incluir el Header
include('partials/header.php');

// 2. Incluir el Sidebar
include('partials/sidebar.php');
?>

<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4" style="padding-top: 60px;">
  
  <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Registro de Sesiones</h1>
  </div>

  <div class="card shadow-sm mb-4">
    <div class="card-header">
      <h5 class="mb-0">Iniciar Nueva Sesión</h5>
    </div>
    <div class="card-body">
      <form action="../controllers/sesion_controller.php" method="POST">
        <input type="hidden" name="action" value="start">
        <div class="row g-3">
          
          <div class="col-md-4">
            <label for="id_estudiante" class="form-label">Estudiante</label>
            <select class="form-select" id="id_estudiante" name="id_estudiante" required>
              <option value="" selected disabled>Seleccionar estudiante...</option>
              <?php foreach ($estudiantes as $est): ?>
                <option value="<?php echo $est['id']; ?>">
                  <?php echo htmlspecialchars($est['apellidos'] . ', ' . $est['nombres'] . ' (' . $est['codigo'] . ')'); ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>
          
          <div class="col-md-3">
            <label for="id_computadora" class="form-label">Computadora Disponible</label>
            <select class="form-select" id="id_computadora" name="id_computadora" required>
              <option value="" selected disabled>Seleccionar PC...</option>
              <?php foreach ($computadoras_disponibles as $pc): ?>
                <option value="<?php echo $pc['id']; ?>">
                  <?php echo htmlspecialchars($pc['codigo_pc']); ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>
          
          <div class="col-md-3">
            <label for="proposito" class="form-label">Propósito</label>
            <input type="text" class="form-control" id="proposito" name="proposito" placeholder="Ej: Tarea de Cálculo">
          </div>

          <div class="col-md-2 d-flex align-items-end">
            <button type="submit" class="btn btn-success w-100">Iniciar Sesión</button>
          </div>
          
        </div>
      </form>
    </div>
  </div>

  <div class="card shadow-sm">
    <div class="card-header">
      <h5 class="mb-0">Sesiones Activas Actualmente</h5>
    </div>
    <div class="card-body">
      <div class="table-responsive">
        <table class="table table-hover">
          <thead class="table-dark">
            <tr>
              <th>Estudiante</th>
              <th>Computadora</th>
              <th>Propósito</th>
              <th>Hora de Inicio</th>
              <th>Acción</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($sesiones_activas as $sesion): ?>
              <tr>
                <td><?php echo htmlspecialchars($sesion['apellidos'] . ', ' . $sesion['nombres']); ?></td>
                <td><?php echo htmlspecialchars($sesion['codigo_pc']); ?></td>
                <td><?php echo htmlspecialchars($sesion['proposito']); ?></td>
                <td><?php echo date('d/m/Y h:i A', strtotime($sesion['fecha_hora_inicio'])); ?></td>
                <td>
                  <a href="../controllers/sesion_controller.php?action=end&id=<?php echo $sesion['id']; ?>" 
                     class="btn btn-sm btn-danger"
                     onclick="return confirm('¿Estás seguro de que quieres finalizar esta sesión?');">
                    Finalizar
                  </a>
                </td>
              </tr>
            <?php endforeach; ?>
            <?php if (empty($sesiones_activas)): ?>
              <tr>
                <td colspan="5" class="text-center">No hay sesiones activas en este momento.</td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

</main>

<?php
// 3. Incluir el Footer
include('partials/footer.php');
?>