<?php
session_start();

if (!isset($_SESSION['usuario_id']) || $_SESSION['rol'] !== 'cliente') {
    echo "<script>
        alert('Acceso denegado. Esta página es solo para clientes.');
        window.location.href = 'Intento chat/Login.php';
    </script>";
    exit();
}

$nombre = htmlspecialchars($_SESSION['nombre']);
$gorras = [
    ['imagen' => '../gorras/gorra1.jpg', 'nombre' => 'Gorra Clásica', 'precio' => 15.99, 'tipo' => 'Plana'],
    ['imagen' => '../gorras/gorra2.jpg', 'nombre' => 'Gorra Urbana', 'precio' => 18.50, 'tipo' => 'Plana'],
    ['imagen' => '../gorras/gorra3.jpg', 'nombre' => 'Gorra Clásica', 'precio' => 15.99, 'tipo' => 'Plana'],
    ['imagen' => '../gorras/gorra4.jpg', 'nombre' => 'Gorra Urbana', 'precio' => 18.50, 'tipo' => 'Plana'],
    ['imagen' => '../gorras/gorra5.jpg', 'nombre' => 'Gorra Clásica', 'precio' => 15.99, 'tipo' => 'Plana'],
    ['imagen' => '../gorras/gorra6.jpg', 'nombre' => 'Gorra Urbana', 'precio' => 18.50, 'tipo' => 'Plana'],
    ['imagen' => '../gorras/gorra7.jpg', 'nombre' => 'Gorra Clásica', 'precio' => 15.99, 'tipo' => 'Curva'],
    ['imagen' => '../gorras/gorra8.jpg', 'nombre' => 'Gorra Urbana', 'precio' => 18.50, 'tipo' => 'Curva'],
    ['imagen' => '../gorras/gorra9.jpg', 'nombre' => 'Gorra Clásica', 'precio' => 15.99, 'tipo' => 'Curva'],
    ['imagen' => '../gorras/gorra10.jpg', 'nombre' => 'Gorra Urbana', 'precio' => 18.50, 'tipo' => 'Curva'],
    ['imagen' => '../gorras/gorra11.jpg', 'nombre' => 'Gorra Clásica', 'precio' => 15.99, 'tipo' => 'Curva'],
    ['imagen' => '../gorras/gorra12.jpg', 'nombre' => 'Gorra Urbana', 'precio' => 18.50, 'tipo' => 'Curva'],
    ['imagen' => '../gorras/gorra13.jpg', 'nombre' => 'Gorra Clásica', 'precio' => 15.99, 'tipo' => 'Curva'],
    ['imagen' => '../gorras/gorra14.jpg', 'nombre' => 'Gorra Urbana', 'precio' => 18.50, 'tipo' => 'Plana'],
    ['imagen' => '../gorras/gorra15.jpg', 'nombre' => 'Gorra Clásica', 'precio' => 15.99, 'tipo' => 'Curva'],
    ['imagen' => '../gorras/gorra16.jpg', 'nombre' => 'Gorra Urbana', 'precio' => 18.50, 'tipo' => 'Plana'],
    ['imagen' => '../gorras/gorra17.jpg', 'nombre' => 'Gorra Clásica', 'precio' => 15.99, 'tipo' => 'Curva'],
    ['imagen' => '../gorras/gorra18.jpg', 'nombre' => 'Gorra Urbana', 'precio' => 18.50, 'tipo' => 'Plana'],
    ['imagen' => '../gorras/gorra19.jpg', 'nombre' => 'Gorra Clásica', 'precio' => 15.99, 'tipo' => 'Curva'],
    ['imagen' => '../gorras/gorra20.jpg', 'nombre' => 'Gorra Urbana', 'precio' => 18.50, 'tipo' => 'Plana'],
    ['imagen' => '../gorras/gorra21.jpg', 'nombre' => 'Gorra Clásica', 'precio' => 15.99, 'tipo' => 'Curva'],
    ['imagen' => '../gorras/gorra22.jpg', 'nombre' => 'Gorra Urbana', 'precio' => 18.50, 'tipo' => 'Plana'],
    ['imagen' => '../gorras/gorra23.jpg', 'nombre' => 'Gorra Clásica', 'precio' => 15.99, 'tipo' => 'Curva'],
    ['imagen' => '../gorras/gorra24.jpg', 'nombre' => 'Gorra Urbana', 'precio' => 18.50, 'tipo' => 'Plana'],
    ['imagen' => '../gorras/gorra25.jpg', 'nombre' => 'Gorra Clásica', 'precio' => 15.99, 'tipo' => 'Curva'],
    ['imagen' => '../gorras/gorra26.jpg', 'nombre' => 'Gorra Urbana', 'precio' => 18.50, 'tipo' => 'Plana'],
    ['imagen' => '../gorras/gorra27.jpg', 'nombre' => 'Gorra Clásica', 'precio' => 15.99, 'tipo' => 'Curva'],
    ['imagen' => '../gorras/gorra28.jpg', 'nombre' => 'Gorra Urbana', 'precio' => 18.50, 'tipo' => 'Plana'],
    ['imagen' => '../gorras/gorra29.jpg', 'nombre' => 'Gorra Clásica', 'precio' => 15.99, 'tipo' => 'Curva'],
    ['imagen' => '../gorras/gorra30.jpg', 'nombre' => 'Gorra Urbana', 'precio' => 18.50, 'tipo' => 'Plana'],
    ['imagen' => '../gorras/gorra31.jpg', 'nombre' => 'Gorra Clásica', 'precio' => 15.99, 'tipo' => 'Curva'],
    ['imagen' => '../gorras/gorra32.jpg', 'nombre' => 'Gorra Urbana', 'precio' => 18.50, 'tipo' => 'Plana'],
    ['imagen' => '../gorras/gorra33.jpg', 'nombre' => 'Gorra Clásica', 'precio' => 15.99, 'tipo' => 'Curva'],
    ['imagen' => '../gorras/gorra34.jpg', 'nombre' => 'Gorra Urbana', 'precio' => 18.50, 'tipo' => 'Plana'],
    // ... más gorras aquí
];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Bootstrap Icons (opcional) -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

<style>
    body {
        background-color: #f8f9fa;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    header {
        background-color: #2a9d8f;
        padding: 20px 0;
        text-align: center;
        color: white;
        font-size: 2rem;
        font-weight: bold;
        font-family: 'Arial Black', Arial, sans-serif;
    }

    h1 {
        margin-top: 30px;
        margin-bottom: 30px;
        text-align: center;
        font-weight: 600;
    }

    .filtros {
        display: flex;
        justify-content: center;
        gap: 20px;
        margin-bottom: 30px;
        flex-wrap: wrap;
    }

    .filtros select {
        padding: 10px;
        font-size: 16px;
        border-radius: 5px;
        border: 1px solid #ced4da;
        width: 220px;
    }

    .grid-gorras {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
        gap: 25px;
        max-width: 1200px;
        margin: auto;
    }

    .gorra {
        display: none;
    }

    .gorra.visible {
        display: block;
    }

    .gorra {
        background: #ffffff;
        border: none;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.05);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .gorra:hover {
        transform: translateY(-5px);
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.1);
    }

    .gorra img {
        width: 100%;
        height: 200px;
        object-fit: cover;
    }

    .gorra p {
        margin: 0;
        padding: 5px 0;
    }

    .gorra .nombre {
        font-weight: bold;
        font-size: 1.1rem;
        color: #343a40;
    }

    .gorra .precio {
        color: #2a9d8f;
        font-size: 1.2rem;
        font-weight: 500;
    }

    .gorra .tipo {
        font-style: italic;w
        color: #6c757d;
        font-size: 0.95rem;
        margin-bottom: 10px;
    }

    footer {
        margin-top: 60px;
    }

    footer h3 {
        margin-bottom: 15px;
    }

    footer a {
        transition: all 0.3s ease-in-out;
    }

    footer a:hover {
        opacity: 0.9;
        transform: scale(1.05);
    }
</style>

<!-- Encabezado -->
<header style="background-color: #2a9d8f; padding: 20px 0; text-align: center; color: white; font-size: 2rem; font-weight: bold; font-family: 'Arial Black', Arial, sans-serif;">
    EMCAPS
</header>
    <title>Menú Cliente - Categorías</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 30px;
            background-color: #f8f8f8;
        }

        h1 {
            text-align: center;
            margin-bottom: 20px;
        }

        .filtros {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-bottom: 30px;
            flex-wrap: wrap;
        }

        select {
            padding: 10px;
            font-size: 16px;
            border-radius: 5px;
            border: 1px solid #ccc;
            width: 200px;
        }

        .grid-gorras {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            max-width: 1100px;
            margin: auto;
        }

        @media (max-width: 900px) {
            .grid-gorras {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 600px) {
            .grid-gorras {
                grid-template-columns: 1fr;
            }
        }

        .gorra {
            background: #fff;
            border: 1px solid #ddd;
            padding: 15px;
            border-radius: 10px;
            text-align: center;
            transition: 0.3s;
        }

        .gorra:hover {
            box-shadow: 0 8px 16px rgba(0,0,0,0.1);
        }

        .gorra img {
            width: 100%;
            height: auto;
            border-radius: 8px;
        }

        .nombre {
            font-weight: bold;
            margin-top: 10px;
        }

        .precio {
            color: #2a9d8f;
        }

        .tipo {
            font-style: italic;
            color: #777;
        }

        .gorra {
            display: none;
        }

        .gorra.visible {
            display: block;
        }
    </style>
</head>
<body>

<h1>Bienvenido <?php echo $nombre; ?>, elige tu gorra favorita</h1>

<div class="filtros">
    <select id="categoria" onchange="filtrarGorras()">
        <option value="todas">Filtrar por tipo (todas)</option>
        <option value="Plana">Plana</option>
        <option value="Curva">Curva</option>
    </select>

    <select id="precio" onchange="filtrarGorras()">
        <option value="todos">Filtrar por precio (todos)</option>
        <option value="menos16">Menos de Q 250.00</option>
        <option value="16-18">Entre Q 250.00 y Q 450.00</option>
        <option value="mas18">Más de Q 450.00</option>
    </select>
</div>

<div class="grid-gorras">
    <?php foreach ($gorras as $gorra): ?>
        <div class="gorra" data-tipo="<?php echo $gorra['tipo']; ?>" data-precio="<?php echo $gorra['precio']; ?>">
    <a href="confirmar pedido.php?nombre=<?php echo urlencode($gorra['nombre']); ?>
        &precio=<?php echo urlencode($gorra['precio']); ?>
        &imagen=<?php echo urlencode($gorra['imagen']); ?>
        &tipo=<?php echo urlencode($gorra['tipo']); ?>">
        
        <img src="<?php echo $gorra['imagen']; ?>" alt="<?php echo $gorra['nombre']; ?>" />
    </a>
    <p><?php echo $gorra['nombre']; ?></p>
    <p class="precio">$<?php echo number_format($gorra['precio'], 2); ?></p>
    <p class="tipo"><?php echo $gorra['tipo']; ?></p>
</div>


    <?php endforeach; ?>
</div>

<script>
function filtrarGorras() {
    const tipoSeleccionado = document.getElementById('categoria').value;
    const precioSeleccionado = document.getElementById('precio').value;
    const gorras = document.querySelectorAll('.gorra');

    gorras.forEach(gorra => {
        const tipo = gorra.getAttribute('data-tipo');
        const precio = parseFloat(gorra.getAttribute('data-precio'));
        let mostrar = true;

        // Filtrado por tipo
        if (tipoSeleccionado !== 'todas' && tipo !== tipoSeleccionado) {
            mostrar = false;
        }

        // Filtrado por precio
        if (precioSeleccionado === 'menos16' && precio >= 16) {
            mostrar = false;
        } else if (precioSeleccionado === '16-18' && (precio < 16 || precio > 18)) {
            mostrar = false;
        } else if (precioSeleccionado === 'mas18' && precio <= 18) {
            mostrar = false;
        }

        if (mostrar) {
            gorra.classList.add('visible');
        } else {
            gorra.classList.remove('visible');
        }
    });
}

// Mostrar todas al cargar
window.onload = filtrarGorras;
</script>




<!-- Pie de página -->
<footer style="background-color: #264653; padding: 20px 0; text-align: center; color: white; margin-top: 60px;">
    <h3>Síguenos en nuestras redes</h3>
    <div style="margin-top: 15px; display: flex; justify-content: center; gap: 20px;">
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

</body>
</html>
