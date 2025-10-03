<?php
session_start();

if (!isset($_SESSION['usuario_id']) || $_SESSION['rol'] !== 'admin') {
    echo "<script>
        alert('Acceso denegado. Esta página es solo para administradores.');
        window.location.href = 'Login.php';
    </script>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel de Administración</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <header style="background-color: #2a9d8f; padding: 20px 0; text-align: center; color: white; font-size: 2rem; font-weight: bold; font-family: 'Arial Black', Arial, sans-serif;">
        EMCAPS
    </header>

    <h1>Bienvenido, <?= htmlspecialchars($_SESSION['nombre']) ?> (Administrador)</h1>
    
    <p>GESTIONA LOS PEDIDOS QUE SE HAN REALIZADO</p>

    <div class="d-flex justify-content-center gap-3 my-4">
        <a href="ver_pedidos.php" class="btn btn-success btn-lg px-4 shadow-sm">
            <i class="bi bi-card-list me-2"></i> Ver Pedidos
        </a>
        <a href="logout.php" class="btn btn-danger btn-lg px-4 shadow-sm">
            <i class="bi bi-box-arrow-right me-2"></i> Cerrar Sesión
        </a>
    </div>



    <footer style="background-color: #264653; padding: 20px 0; text-align: center; color: white; margin-top: 60px;">
        <h3>Síguenos en nuestras redes</h3>
        <div style="margin-top: 15px; display: flex; justify-content: center; gap: 20px; flex-wrap: wrap;">
            <a href="https://www.facebook.com/profile.php?id=61559208573244" target="_blank" 
               style="background-color: #3b5998; color: white; padding: 10px 20px; border-radius: 5px; text-decoration: none; font-weight: bold; display: flex; align-items: center; gap: 8px;">
                <!-- Ícono Facebook SVG -->
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="white" viewBox="0 0 24 24"><path d="M22.675 0h-21.35c-.732 0-1.325.593-1.325 1.325v21.351c0 .731.593 1.324 1.325 1.324h11.495v-9.294h-3.128v-3.622h3.128v-2.671c0-3.1 1.893-4.788 4.659-4.788 1.325 0 2.466.099 2.797.143v3.243l-1.918.001c-1.504 0-1.795.715-1.795 1.763v2.31h3.587l-.467 3.622h-3.12V24h6.116c.73 0 1.324-.593 1.324-1.324V1.325c0-.732-.594-1.325-1.324-1.325z"/></svg>
                Facebook
            </a>

            <a href="https://www.instagram.com/emcapsemcaps?utm_source=ig_web_button_share_sheet&igsh=ZDNlZDc0MzIxNw==" target="_blank" 
               style="background-color: #e1306c; color: white; padding: 10px 20px; border-radius: 5px; text-decoration: none; font-weight: bold; display: flex; align-items: center; gap: 8px;">
                <!-- Ícono Instagram SVG -->
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="white" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.849.07 1.366.062 2.633.35 3.608 1.325.974.975 1.262 2.242 1.325 3.608.058 1.265.069 1.645.069 4.849s-.012 3.584-.07 4.849c-.062 1.366-.35 2.633-1.325 3.608-.975.974-2.242 1.262-3.608 1.325-1.265.058-1.645.069-4.849.069s-3.584-.012-4.849-.07c-1.366-.062-2.633-.35-3.608-1.325-.974-.975-1.262-2.242-1.325-3.608-.058-1.265-.069-1.645-.069-4.849s.012-3.584.07-4.849c.062-1.366.35-2.633 1.325-3.608.975-.974 2.242-1.262 3.608-1.325 1.265-.058 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.013-4.947.072-1.514.07-2.942.332-4.01 1.4-1.068 1.068-1.33 2.495-1.4 4.01-.058 1.28-.072 1.688-.072 4.947s.014 3.667.072 4.947c.07 1.514.332 2.942 1.4 4.01 1.068 1.068 2.495 1.33 4.01 1.4 1.28.058 1.688.072 4.947.072s3.667-.014 4.947-.072c1.514-.07 2.942-.332 4.01-1.4 1.068-1.068 1.33-2.495 1.4-4.01.058-1.28.072-1.688.072-4.947s-.014-3.667-.072-4.947c-.07-1.514-.332-2.942-1.4-4.01-1.068-1.068-2.495-1.33-4.01-1.4-1.28-.059-1.688-.072-4.947-.072z"/><path d="M12 5.838a6.162 6.162 0 1 0 0 12.324 6.162 6.162 0 0 0 0-12.324zm0 10.162a3.999 3.999 0 1 1 0-7.998 3.999 3.999 0 0 1 0 7.998z"/><circle cx="18.406" cy="5.594" r="1.44"/></svg>
                Instagram
            </a>

            <a href="https://wa.me/33640437" target="_blank" 
               style="background-color: #25d366; color: white; padding: 10px 20px; border-radius: 5px; text-decoration: none; font-weight: bold; display: flex; align-items: center; gap: 8px;">
                <!-- Ícono WhatsApp SVG -->
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="white" viewBox="0 0 24 24"><path d="M20.52 3.48A11.816 11.816 0 0 0 12.06.006c-6.623 0-12 5.377-12 12 0 2.114.555 4.18 1.609 5.999L.001 24l7.01-1.623a11.934 11.934 0 0 0 4.948 1.163c6.622 0 12-5.377 12-12 0-3.191-1.243-6.2-3.439-8.522zm-8.47 17.457c-1.584 0-3.134-.425-4.47-1.23l-.32-.195-4.158.963.881-4.058-.208-.337a8.321 8.321 0 0 1-1.28-4.332c0-4.6 3.74-8.338 8.348-8.338 2.23 0 4.324.87 5.89 2.456a8.33 8.33 0 0 1 2.46 5.87c-.003 4.6-3.74 8.337-8.34 8.337zm4.568-6.254c-.252-.126-1.489-.736-1.721-.819-.232-.084-.4-.126-.57.126-.17.252-.657.819-.805.986-.148.17-.296.19-.548.063-.252-.126-1.063-.39-2.025-1.25-.75-.67-1.256-1.5-1.404-1.752-.148-.252-.016-.39.11-.516.114-.114.252-.296.378-.444.126-.148.168-.252.252-.42.084-.17.042-.318-.02-.444-.063-.126-.57-1.37-.78-1.875-.205-.49-.414-.424-.57-.433-.148-.007-.318-.008-.487-.008-.17 0-.444.063-.678.318-.232.252-.89.87-.89 2.12 0 1.25.912 2.458 1.04 2.63.126.17 1.79 2.738 4.333 3.837.605.262 1.076.418 1.443.534.606.193 1.158.166 1.594.101.486-.07 1.489-.61 1.7-1.2.21-.59.21-1.095.147-1.2-.06-.104-.226-.168-.477-.293z"/></svg>
                WhatsApp
            </a>
        </div>
    </footer>

    <!-- Bootstrap JS Bundle (Popper + Bootstrap JS) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Header
        document.querySelector('header').classList.add('bg-primary', 'py-3', 'text-center', 'text-white', 'fs-1', 'fw-bold', 'mb-4', 'font-monospace');

        // Body content container
        const h1 = document.querySelector('h1');
        h1.classList.add('text-center', 'mb-4', 'mt-3');

        const p = document.querySelector('p');
        p.classList.add('text-center', 'mb-4');

        // Ul list
        const ul = document.querySelector('ul');
        ul.classList.add('list-group', 'w-50', 'mx-auto', 'mb-5');
        ul.querySelectorAll('li').forEach(li => {
            li.classList.add('list-group-item', 'text-center');
        });

        // Footer
        const footer = document.querySelector('footer');
        footer.classList.add('mt-auto', 'py-4', 'bg-dark', 'text-white', 'text-center');

        const footerH3 = footer.querySelector('h3');
        footerH3.classList.add('mb-3');

        const footerLinksContainer = footer.querySelector('div');
        footerLinksContainer.classList.add('d-flex', 'justify-content-center', 'gap-3', 'flex-wrap');
    });
    </script>
</body>
</html>
