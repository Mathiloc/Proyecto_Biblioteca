<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

require_once '../config/database.php';

try {
    $stmt = $pdo->query("SELECT * FROM estudiantes ORDER BY apellidos ASC");
    $estudiantes = $stmt->fetchAll();
} catch (PDOException $e) {
    die("Error al obtener estudiantes: " . $e->getMessage());
}

include('partials/header.php');
include('partials/sidebar.php');
?>

<!--Main layout-->
<main>
  <div class="container pt-4">
    <div class="d-flex justify-content-between align-items-center">
        <h1 class="h2 mb-4">Gestión de Estudiantes</h1>
        <button type="button" class="btn btn-primary" data-mdb-ripple-init data-mdb-modal-init data-mdb-target="#studentModal" id="addStudentBtn">
            <i class="fas fa-plus me-2"></i> Añadir Estudiante
        </button>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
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
                                <button type="button" class="btn btn-warning btn-sm px-3 editBtn" data-mdb-ripple-init data-mdb-modal-init data-mdb-target="#studentModal"
                                        data-id="<?php echo $estudiante['id']; ?>"
                                        data-codigo="<?php echo htmlspecialchars($estudiante['codigo']); ?>"
                                        data-nombres="<?php echo htmlspecialchars($estudiante['nombres']); ?>"
                                        data-apellidos="<?php echo htmlspecialchars($estudiante['apellidos']); ?>"
                                        data-carrera="<?php echo htmlspecialchars($estudiante['carrera']); ?>">
                                    <i class="fas fa-pencil-alt"></i>
                                </button>
                                <a href="../controllers/estudiante_controller.php?action=delete&id=<?php echo $estudiante['id']; ?>" 
                                   class="btn btn-danger btn-sm px-3" data-mdb-ripple-init
                                   onclick="return confirm('¿Estás seguro de que quieres eliminar a este estudiante?');">
                                    <i class="fas fa-trash-alt"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
  </div>
</main>
<!--Main layout-->

<!-- Modal -->
<div class="modal fade" id="studentModal" tabindex="-1" aria-labelledby="studentModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form action="../controllers/estudiante_controller.php" method="POST">
        <div class="modal-header">
          <h5 class="modal-title" id="studentModalLabel">Añadir Estudiante</h5>
          <button type="button" class="btn-close" data-mdb-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="action" id="formAction" value="create">
          <input type="hidden" name="id" id="studentId">

          <!-- 2 column grid layout with text inputs for the first and last names -->
          <div class="row mb-4">
            <div class="col">
              <div data-mdb-input-init class="form-outline">
                <input type="text" id="nombres" name="nombres" class="form-control" required />
                <label class="form-label" for="nombres">Nombres</label>
              </div>
            </div>
            <div class="col">
              <div data-mdb-input-init class="form-outline">
                <input type="text" id="apellidos" name="apellidos" class="form-control" required />
                <label class="form-label" for="apellidos">Apellidos</label>
              </div>
            </div>
          </div>

          <!-- Text input -->
          <div data-mdb-input-init class="form-outline mb-4">
            <input type="text" id="codigo" name="codigo" class="form-control" required />
            <label class="form-label" for="codigo">Código</label>
          </div>

          <!-- Text input -->
          <div data-mdb-input-init class="form-outline mb-4">
            <input type="text" id="carrera" name="carrera" class="form-control" />
            <label class="form-label" for="carrera">Carrera</label>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-mdb-dismiss="modal">Cerrar</button>
          <button type="submit" class="btn btn-primary">Guardar Cambios</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const studentModal = document.getElementById('studentModal');
    const studentModalInstance = new mdb.Modal(studentModal);

    // JS para los botones de "Editar"
    document.querySelectorAll('.editBtn').forEach(button => {
        button.addEventListener('click', function() {
            document.getElementById('studentModalLabel').innerText = 'Editar Estudiante';
            document.getElementById('formAction').value = 'update';
            
            document.getElementById('studentId').value = this.dataset.id;
            document.getElementById('codigo').value = this.dataset.codigo;
            document.getElementById('nombres').value = this.dataset.nombres;
            document.getElementById('apellidos').value = this.dataset.apellidos;
            document.getElementById('carrera').value = this.dataset.carrera;

            // Forzar la actualización de las etiquetas flotantes de MDB
            document.querySelectorAll('.form-outline').forEach((formOutline) => {
                new mdb.Input(formOutline).update();
            });
        });
    });

    // JS para el botón de "Añadir Nuevo Estudiante"
    document.getElementById('addStudentBtn').addEventListener('click', function() {
        document.getElementById('studentModalLabel').innerText = 'Añadir Estudiante';
        document.getElementById('formAction').value = 'create';
        
        document.getElementById('studentId').value = '';
        document.getElementById('codigo').value = '';
        document.getElementById('nombres').value = '';
        document.getElementById('apellidos').value = '';
        document.getElementById('carrera').value = '';

        document.querySelectorAll('.form-outline').forEach((formOutline) => {
            new mdb.Input(formOutline).update();
        });
    });
});
</script>

<?php
include('partials/footer.php');
?>