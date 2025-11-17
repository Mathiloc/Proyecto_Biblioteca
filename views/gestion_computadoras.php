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
    $stmt = $pdo->query("SELECT * FROM computadoras ORDER BY codigo_pc ASC");
    $computadoras = $stmt->fetchAll();
} catch (PDOException $e) {
    echo "Error al obtener computadoras: " . $e->getMessage();
    die();
}

// 1. Incluir el Header
include('partials/header.php');

// 2. Incluir el Sidebar
include('partials/sidebar.php');
?>

<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4" style="padding-top: 60px;">
  
  <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Gestión de Computadoras</h1>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#pcModal" id="addPcBtn">
      Añadir Nueva Computadora
    </button>
  </div>

  <div class="table-responsive">
    <table class="table table-striped table-hover">
      <thead class="table-dark">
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
                  $claseBadge = 'bg-success';
                } elseif ($estado == 'ocupada') {
                  $claseBadge = 'bg-warning text-dark';
                } elseif ($estado == 'mantenimiento') {
                  $claseBadge = 'bg-danger';
                }
              ?>
              <span class="badge <?php echo $claseBadge; ?>"><?php echo ucfirst($estado); ?></span>
            </td>
            
            <td>
              <button class="btn btn-sm btn-warning editBtn"
                      data-id="<?php echo $pc['id']; ?>"
                      data-codigo_pc="<?php echo htmlspecialchars($pc['codigo_pc']); ?>"
                      data-ubicacion="<?php echo htmlspecialchars($pc['ubicacion']); ?>"
                      data-estado="<?php echo htmlspecialchars($pc['estado']); ?>"
                      data-bs-toggle="modal" 
                      data-bs-target="#pcModal">
                <i class="bi bi-pencil-fill"></i> Editar
              </button>
              
              <a href="../controllers/pc_controller.php?action=delete&id=<?php echo $pc['id']; ?>" 
                 class="btn btn-sm btn-danger"
                 onclick="return confirm('¿Estás seguro de que quieres eliminar esta computadora?');">
                <i class="bi bi-trash-fill"></i> Borrar
              </a>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>

</main>

<div class="modal fade" id="pcModal" tabindex="-1" aria-labelledby="pcModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      
      <form action="../controllers/pc_controller.php" method="POST">
        <div class="modal-header">
          <h5 class="modal-title" id="pcModalLabel">Añadir Computadora</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          
          <input type="hidden" name="action" id="formAction" value="create">
          <input type="hidden" name="id" id="pcId">

          <div class="mb-3">
            <label for="codigo_pc" class="form-label">Código PC (Ej: LAB01-PC05)</label>
            <input type="text" class="form-control" id="codigo_pc" name="codigo_pc" required>
          </div>
          <div class="mb-3">
            <label for="ubicacion" class="form-label">Ubicación (Ej: Fila A, Puesto 1)</label>
            <input type="text" class="form-control" id="ubicacion" name="ubicacion" required>
          </div>
          
          <div class="mb-3">
            <label for="estado" class="form-label">Estado</label>
            <select class="form-select" id="estado" name="estado" required>
              <option value="disponible">Disponible</option>
              <option value="ocupada">Ocupada</option>
              <option value="mantenimiento">Mantenimiento</option>
            </select>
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
    
    const addPcBtn = document.getElementById('addPcBtn');

    // JS para los botones de "Editar"
    const editButtons = document.querySelectorAll('.editBtn');
    editButtons.forEach(button => {
        button.addEventListener('click', function() {
            document.getElementById('pcModalLabel').innerText = 'Editar Computadora';
            document.getElementById('formAction').value = 'update';
            
            // Rellenar el formulario con los datos del botón
            document.getElementById('pcId').value = this.dataset.id;
            document.getElementById('codigo_pc').value = this.dataset.codigo_pc;
            document.getElementById('ubicacion').value = this.dataset.ubicacion;
            document.getElementById('estado').value = this.dataset.estado;
        });
    });

    // JS para el botón de "Añadir Nueva"
    addPcBtn.addEventListener('click', function() {
        document.getElementById('pcModalLabel').innerText = 'Añadir Computadora';
        document.getElementById('formAction').value = 'create';
        
        // Limpiar el formulario
        document.getElementById('pcId').value = '';
        document.getElementById('codigo_pc').value = '';
        document.getElementById('ubicacion').value = '';
        document.getElementById('estado').value = 'disponible'; // Resetear a 'disponible'
    });
});
</script>


<?php
// 3. Incluir el Footer
include('partials/footer.php');
?>