<?php
// --- INICIO DEL GUARDIA DE SEGURIDAD ---
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}
// --- FIN DEL GUARDIA DE SEGURIDAD ---

// Incluir la conexión a la BD
require_once '../config/database.php';

// --- LÓGICA DE CONSULTA (READ) ---
try {
    // Preparamos la consulta para obtener todos los estudiantes
    $stmt = $pdo->query("SELECT * FROM estudiantes ORDER BY apellidos ASC");
    $estudiantes = $stmt->fetchAll(); // Obtenemos todos los registros
} catch (PDOException $e) {
    echo "Error al obtener estudiantes: " . $e->getMessage();
    die();
}

// 1. Incluir el Header
include('partials/header.php');

// 2. Incluir el Sidebar
include('partials/sidebar.php');
?>

<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4" style="padding-top: 60px;">
  
  <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Gestión de Estudiantes</h1>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#studentModal" id="addStudentBtn">
      Añadir Nuevo Estudiante
    </button>
  </div>

  <div class="table-responsive">
    <table class="table table-striped table-hover">
      <thead class="table-dark">
        <tr>
          <th>Código</th>
          <th>Nombres</th>
          <th>Apellidos</th>
          <th>Carrera</th>
          <th>Acciones</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($estudiantes as $estudiante): ?>
          <tr>
            <td><?php echo htmlspecialchars($estudiante['codigo']); ?></td>
            <td><?php echo htmlspecialchars($estudiante['nombres']); ?></td>
            <td><?php echo htmlspecialchars($estudiante['apellidos']); ?></td>
            <td><?php echo htmlspecialchars($estudiante['carrera']); ?></td>
            <td>
              <button class="btn btn-sm btn-warning editBtn"
                      data-id="<?php echo $estudiante['id']; ?>"
                      data-codigo="<?php echo htmlspecialchars($estudiante['codigo']); ?>"
                      data-nombres="<?php echo htmlspecialchars($estudiante['nombres']); ?>"
                      data-apellidos="<?php echo htmlspecialchars($estudiante['apellidos']); ?>"
                      data-carrera="<?php echo htmlspecialchars($estudiante['carrera']); ?>"
                      data-bs-toggle="modal" 
                      data-bs-target="#studentModal">
                <i class="bi bi-pencil-fill"></i> Editar
              </button>
              
              <a href="../controllers/estudiante_controller.php?action=delete&id=<?php echo $estudiante['id']; ?>" 
                 class="btn btn-sm btn-danger"
                 onclick="return confirm('¿Estás seguro de que quieres eliminar a este estudiante?');">
                <i class="bi bi-trash-fill"></i> Borrar
              </a>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>

</main>

<div class="modal fade" id="studentModal" tabindex="-1" aria-labelledby="studentModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      
      <form action="../controllers/estudiante_controller.php" method="POST">
        <div class="modal-header">
          <h5 class="modal-title" id="studentModalLabel">Añadir Estudiante</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          
          <input type="hidden" name="action" id="formAction" value="create">
          <input type="hidden" name="id" id="studentId">

          <div class="mb-3">
            <label for="codigo" class="form-label">Código</label>
            <input type="text" class="form-control" id="codigo" name="codigo" required>
          </div>
          <div class="mb-3">
            <label for="nombres" class="form-label">Nombres</label>
            <input type="text" class="form-control" id="nombres" name="nombres" required>
          </div>
          <div class="mb-3">
            <label for="apellidos" class="form-label">Apellidos</label>
            <input type="text" class="form-control" id="apellidos" name="apellidos" required>
          </div>
          <div class="mb-3">
            <label for="carrera" class="form-label">Carrera</label>
            <input type="text" class="form-control" id="carrera" name="carrera">
          </div>
          
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
          <button type="submit" class="btn btn-primary">Guardar Cambios</button>
        </div>
      </form>
    </div>
  </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function() {
    
    const studentModal = document.getElementById('studentModal');
    const addStudentBtn = document.getElementById('addStudentBtn');

    // JS para los botones de "Editar"
    const editButtons = document.querySelectorAll('.editBtn');
    editButtons.forEach(button => {
        button.addEventListener('click', function() {
            // 1. Cambiar el título del modal
            document.getElementById('studentModalLabel').innerText = 'Editar Estudiante';
            
            // 2. Cambiar la acción del formulario a "update"
            document.getElementById('formAction').value = 'update';
            
            // 3. Rellenar el formulario con los datos del botón (data- attributes)
            document.getElementById('studentId').value = this.dataset.id;
            document.getElementById('codigo').value = this.dataset.codigo;
            document.getElementById('nombres').value = this.dataset.nombres;
            document.getElementById('apellidos').value = this.dataset.apellidos;
            document.getElementById('carrera').value = this.dataset.carrera;
        });
    });

    // JS para el botón de "Añadir Nuevo Estudiante"
    addStudentBtn.addEventListener('click', function() {
        // 1. Poner el título original
        document.getElementById('studentModalLabel').innerText = 'Añadir Estudiante';
        
        // 2. Cambiar la acción a "create"
        document.getElementById('formAction').value = 'create';
        
        // 3. Limpiar el formulario
        document.getElementById('studentId').value = '';
        document.getElementById('codigo').value = '';
        document.getElementById('nombres').value = '';
        document.getElementById('apellidos').value = '';
        document.getElementById('carrera').value = '';
    });
});
</script>


<?php
// 3. Incluir el Footer
include('partials/footer.php');
?>