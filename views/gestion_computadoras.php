<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

require_once '../config/database.php';

try {
    $stmt = $pdo->query("SELECT * FROM computadoras ORDER BY codigo_pc ASC");
    $computadoras = $stmt->fetchAll();
} catch (PDOException $e) {
    die("Error al obtener computadoras: " . $e->getMessage());
}

include('partials/header.php');
include('partials/sidebar.php');
?>

<!--Main layout-->
<main>
  <div class="container pt-4">
    <div class="d-flex justify-content-between align-items-center">
        <h1 class="h2 mb-4">Gestión de Computadoras</h1>
        <button type="button" class="btn btn-primary" data-mdb-ripple-init data-mdb-modal-init data-mdb-target="#pcModal" id="addPcBtn">
            <i class="fas fa-plus me-2"></i> Añadir Computadora
        </button>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Código PC</th>
                            <th>Ubicación</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($computadoras as $pc): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($pc['codigo_pc']); ?></td>
                            <td><?php echo htmlspecialchars($pc['ubicacion']); ?></td>
                            <td>
                                <?php
                                    $estado = htmlspecialchars($pc['estado']);
                                    $claseBadge = '';
                                    if ($estado == 'disponible') {
                                    $claseBadge = 'badge-success';
                                    } elseif ($estado == 'ocupada') {
                                    $claseBadge = 'badge-warning';
                                    } elseif ($estado == 'mantenimiento') {
                                    $claseBadge = 'badge-danger';
                                    }
                                ?>
                                <span class="badge rounded-pill <?php echo $claseBadge; ?>"><?php echo ucfirst($estado); ?></span>
                            </td>
                            <td>
                                <button type="button" class="btn btn-warning btn-sm px-3 editBtn" data-mdb-ripple-init data-mdb-modal-init data-mdb-target="#pcModal"
                                        data-id="<?php echo $pc['id']; ?>"
                                        data-codigo_pc="<?php echo htmlspecialchars($pc['codigo_pc']); ?>"
                                        data-ubicacion="<?php echo htmlspecialchars($pc['ubicacion']); ?>"
                                        data-estado="<?php echo htmlspecialchars($pc['estado']); ?>">
                                    <i class="fas fa-pencil-alt"></i>
                                </button>
                                <a href="../controllers/pc_controller.php?action=delete&id=<?php echo $pc['id']; ?>" 
                                   class="btn btn-danger btn-sm px-3" data-mdb-ripple-init
                                   onclick="return confirm('¿Estás seguro de que quieres eliminar esta computadora?');">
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
<div class="modal fade" id="pcModal" tabindex="-1" aria-labelledby="pcModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form action="../controllers/pc_controller.php" method="POST">
        <div class="modal-header">
          <h5 class="modal-title" id="pcModalLabel">Añadir Computadora</h5>
          <button type="button" class="btn-close" data-mdb-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="action" id="formAction" value="create">
          <input type="hidden" name="id" id="pcId">

          <!-- Text input -->
          <div data-mdb-input-init class="form-outline mb-4">
            <input type="text" id="codigo_pc" name="codigo_pc" class="form-control" required />
            <label class="form-label" for="codigo_pc">Código PC (Ej: LAB01-PC05)</label>
          </div>

          <!-- Text input -->
          <div data-mdb-input-init class="form-outline mb-4">
            <input type="text" id="ubicacion" name="ubicacion" class="form-control" required />
            <label class="form-label" for="ubicacion">Ubicación (Ej: Fila A, Puesto 1)</label>
          </div>
          
          <!-- Select -->
          <select class="form-select" id="estado" name="estado" required>
              <option value="disponible" selected>Disponible</option>
              <option value="ocupada">Ocupada</option>
              <option value="mantenimiento">Mantenimiento</option>
          </select>
          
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
    const pcModal = document.getElementById('pcModal');
    const pcModalInstance = new mdb.Modal(pcModal);

    // JS para los botones de "Editar"
    document.querySelectorAll('.editBtn').forEach(button => {
        button.addEventListener('click', function() {
            document.getElementById('pcModalLabel').innerText = 'Editar Computadora';
            document.getElementById('formAction').value = 'update';
            
            document.getElementById('pcId').value = this.dataset.id;
            document.getElementById('codigo_pc').value = this.dataset.codigo_pc;
            document.getElementById('ubicacion').value = this.dataset.ubicacion;
            document.getElementById('estado').value = this.dataset.estado;

            document.querySelectorAll('.form-outline').forEach((formOutline) => {
                new mdb.Input(formOutline).update();
            });
        });
    });

    // JS para el botón de "Añadir Nueva"
    document.getElementById('addPcBtn').addEventListener('click', function() {
        document.getElementById('pcModalLabel').innerText = 'Añadir Computadora';
        document.getElementById('formAction').value = 'create';
        
        document.getElementById('pcId').value = '';
        document.getElementById('codigo_pc').value = '';
        document.getElementById('ubicacion').value = '';
        document.getElementById('estado').value = 'disponible';

        document.querySelectorAll('.form-outline').forEach((formOutline) => {
            new mdb.Input(formOutline).update();
        });
    });
});
</script>

<?php
include('partials/footer.php');
?>