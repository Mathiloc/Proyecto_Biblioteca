<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

require_once '../config/database.php';

try {
    // Obtener Estudiantes
    $stmt_est = $pdo->query("SELECT id, codigo, nombres, apellidos FROM estudiantes ORDER BY apellidos ASC");
    $estudiantes = $stmt_est->fetchAll();

    // Obtener Computadoras DISPONIBLES
    $stmt_pc = $pdo->query("SELECT id, codigo_pc FROM computadoras WHERE estado = 'disponible' ORDER BY codigo_pc ASC");
    $computadoras_disponibles = $stmt_pc->fetchAll();

    // Obtener Sesiones ACTIVAS
    $sql_sesiones = "
        SELECT s.id, e.nombres, e.apellidos, c.codigo_pc, s.fecha_hora_inicio, s.proposito
        FROM sesiones s
        JOIN estudiantes e ON s.id_estudiante = e.id
        JOIN computadoras c ON s.id_computadora = c.id
        WHERE s.fecha_hora_fin IS NULL
        ORDER BY s.fecha_hora_inicio ASC
    ";
    $stmt_sesiones = $pdo->query($sql_sesiones);
    $sesiones_activas = $stmt_sesiones->fetchAll();

} catch (PDOException $e) {
    die("Error al cargar datos de sesión: " . $e->getMessage());
}

include('partials/header.php');
include('partials/sidebar.php');
?>

<!--Main layout-->
<main>
  <div class="container pt-4">
    <h1 class="h2 mb-4">Registro de Sesiones</h1>

    <!-- Formulario para iniciar sesión -->
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0">Iniciar Nueva Sesión</h5>
        </div>
        <div class="card-body">
            <form action="../controllers/sesion_controller.php" method="POST">
                <input type="hidden" name="action" value="start">
                <div class="row g-3 align-items-center">
                    <div class="col-md-4">
                        <select class="form-select" name="id_estudiante" required>
                            <option value="" selected disabled>Seleccionar estudiante...</option>
                            <?php foreach ($estudiantes as $est): ?>
                            <option value="<?php echo $est['id']; ?>">
                                <?php echo htmlspecialchars($est['apellidos'] . ', ' . $est['nombres'] . ' (' . $est['codigo'] . ')'); ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select class="form-select" name="id_computadora" required>
                            <option value="" selected disabled>Seleccionar PC disponible...</option>
                            <?php foreach ($computadoras_disponibles as $pc): ?>
                            <option value="<?php echo $pc['id']; ?>">
                                <?php echo htmlspecialchars($pc['codigo_pc']); ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <div data-mdb-input-init class="form-outline">
                            <input type="text" id="proposito" name="proposito" class="form-control" />
                            <label class="form-label" for="proposito">Propósito (Ej: Tarea)</label>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-success btn-block" data-mdb-ripple-init>Iniciar Sesión</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Tabla de sesiones activas -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Sesiones Activas Actualmente</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Estudiante</th>
                            <th>Computadora</th>
                            <th>Propósito</th>
                            <th>Hora de Inicio</th>
                            <th>Acción</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($sesiones_activas)): ?>
                        <tr>
                            <td colspan="5" class="text-center">No hay sesiones activas en este momento.</td>
                        </tr>
                        <?php else: ?>
                            <?php foreach ($sesiones_activas as $sesion): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($sesion['apellidos'] . ', ' . $sesion['nombres']); ?></td>
                                <td><?php echo htmlspecialchars($sesion['codigo_pc']); ?></td>
                                <td><?php echo htmlspecialchars($sesion['proposito']); ?></td>
                                <td><?php echo date('d/m/Y h:i A', strtotime($sesion['fecha_hora_inicio'])); ?></td>
                                <td>
                                    <a href="../controllers/sesion_controller.php?action=end&id=<?php echo $sesion['id']; ?>" 
                                       class="btn btn-danger btn-sm" data-mdb-ripple-init
                                       onclick="return confirm('¿Estás seguro de que quieres finalizar esta sesión?');">
                                        Finalizar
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

<?php
include('partials/footer.php');
?>