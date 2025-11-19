<!-- Custom Sidebar -->
<nav id="custom-sidebar" class="custom-sidebar">
    <div class="logo-wrapper text-center py-4">
        <i class="fa-solid fa-book" style="color: white; font-size: 3rem;"></i>
        <span style="color: white; font-size: 1.5rem; font-weight: bold; display: block;">T.C</span>
    </div>

    <ul class="sidenav-menu">
        <li><a href="dashboard.php" class="sidenav-link"><i class="fas fa-tachometer-alt fa-fw me-3"></i><span>Dashboard</span></a></li>
        <li><a href="gestion_sesiones.php" class="sidenav-link"><i class="fas fa-clock fa-fw me-3"></i><span>Registro de Sesiones</span></a></li>
        <li><a href="gestion_estudiantes.php" class="sidenav-link"><i class="fas fa-users fa-fw me-3"></i><span>Estudiantes</span></a></li>
        <li><a href="gestion_computadoras.php" class="sidenav-link"><i class="fas fa-laptop fa-fw me-3"></i><span>Computadoras</span></a></li>
        <li><a href="reportes.php" class="sidenav-link"><i class="fas fa-chart-line fa-fw me-3"></i><span>Reportes</span></a></li>
    </ul>
</nav>
<!-- Custom Sidebar -->

<!-- Navbar -->
<nav id="main-navbar" class="navbar navbar-expand-lg navbar-light bg-white fixed-top">
    <div class="container-fluid">
        <!-- Mobile Toggler -->
        <button id="sidebar-toggler" class="btn btn-link d-lg-none" type="button">
            <i class="fas fa-bars"></i>
        </button>

        <!-- Slim Toggler for desktop -->
        <button id="sidebar-slim-toggler" class="btn btn-link d-none d-lg-block" type="button">
            <i class="fas fa-bars"></i>
        </button>

        <a class="navbar-brand" href="dashboard.php">

        </a>

        <ul class="navbar-nav ms-auto d-flex flex-row">
            <li class="nav-item">
                <span class="nav-link me-3 me-lg-0">
                    Bienvenido, <?php echo htmlspecialchars($_SESSION['user_nombre']); ?>
                </span>
            </li>
            <li class="nav-item">
                <a class="nav-link me-3 me-lg-0" href="../logout.php" title="Cerrar Sesión">
                    <i class="fas fa-sign-out-alt"></i>
                </a>
            </li>
        </ul>
    </div>
</nav>
<!-- Navbar -->
</header>