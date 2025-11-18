<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Sistema Biblioteca</title>
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />
  <!-- Google Fonts Roboto -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700;900&display=swap" />
  <!-- MDB -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/mdb-ui-kit@7.3.0/css/mdb.min.css" />
  <style>
    body {
      background-color: #fbfbfb;
    }
    main {
        margin-top: 58px;
        transition: padding-left 0.3s ease-in-out;
    }

    /* Custom Sidebar Styles */
    .custom-sidebar {
      position: fixed;
      top: 0;
      left: 0;
      height: 100vh;
      width: 240px;
      background-color: #1266f1; /* MDB Primary Blue */
      z-index: 1035;
      transition: all 0.3s ease-in-out;
    }

    .custom-sidebar .sidenav-menu {
      padding: 0;
      list-style: none;
    }

    .custom-sidebar .sidenav-link {
      display: flex;
      align-items: center;
      padding: 1rem 1.5rem;
      color: rgba(255, 255, 255, 0.8);
      text-decoration: none;
      transition: all 0.2s ease-in-out;
      font-weight: 500;
      white-space: nowrap;
    }

    .custom-sidebar .sidenav-link:hover {
      background-color: white;
      color: #1266f1;
    }
    
    .custom-sidebar .sidenav-link i {
        color: white;
        transition: color 0.2s ease-in-out;
    }

    .custom-sidebar .sidenav-link:hover i {
        color: #1266f1;
    }

    .custom-sidebar .sidenav-link.active {
        background-color: rgba(255, 255, 255, 0.15);
        color: #fff;
        font-weight: 700;
    }

    .custom-sidebar .sidenav-link.active i {
        color: #fff;
    }

    .custom-sidebar .logo-wrapper {
        padding: 1.5rem;
        transition: all 0.3s ease-in-out;
    }
    .custom-sidebar .logo-wrapper img {
        transition: all 0.3s ease-in-out;
    }

    /* Slim Sidebar Styles */
    body.sidebar-slim .custom-sidebar {
        width: 80px;
    }
    body.sidebar-slim .custom-sidebar .sidenav-link span {
        display: none;
    }
    body.sidebar-slim .custom-sidebar .logo-wrapper {
        padding: 1rem;
    }
    body.sidebar-slim .custom-sidebar .logo-wrapper img {
        width: 50px !important;
        height: 50px !important;
    }
    body.sidebar-slim main,
    body.sidebar-slim #main-navbar {
        padding-left: 80px;
    }


    /* Responsive Styles */
    @media (min-width: 992px) {
      main,
      #main-navbar {
        padding-left: 240px;
        transition: padding-left 0.3s ease-in-out;
      }
    }

    @media (max-width: 991.98px) {
      .custom-sidebar {
        transform: translateX(-240px);
      }
      .custom-sidebar.active {
        transform: translateX(0);
      }
    }
  </style>
</head>
<body>
<script>
  document.addEventListener('DOMContentLoaded', function() {
    const sidebarToggler = document.getElementById('sidebar-toggler');
    const sidebar = document.getElementById('custom-sidebar');
    const slimToggler = document.getElementById('sidebar-slim-toggler');

    // Mobile sidebar toggle
    if (sidebarToggler && sidebar) {
      sidebarToggler.addEventListener('click', function() {
        sidebar.classList.toggle('active');
      });
    }

    // Slim sidebar toggle for desktop
    if (slimToggler) {
      slimToggler.addEventListener('click', function() {
        document.body.classList.toggle('sidebar-slim');
      });
    }

    // Active sidebar link
    try {
        const currentPage = window.location.pathname.split('/').pop();
        const sidebarLinks = document.querySelectorAll('.custom-sidebar .sidenav-link');

        sidebarLinks.forEach(link => {
            const linkPage = link.getAttribute('href');
            if (linkPage === currentPage) {
                link.classList.add('active');
            }
        });
    } catch (e) {
        console.error("Error setting active sidebar link", e);
    }
  });
</script>
<header>