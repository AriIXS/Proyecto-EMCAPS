<?php
session_start();

// Verificamos que haya datos recibidos
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST['nombre'] ?? '';
    $precio = $_POST['precio'] ?? 0;
    $imagen = $_POST['imagen'] ?? '';
    $tipo = $_POST['tipo'] ?? '';

    if ($nombre && $precio && $imagen) {
        // Si no existe el carrito en sesión, lo creamos
        if (!isset($_SESSION['carrito'])) {
            $_SESSION['carrito'] = [];
        }

        // Añadimos el nuevo pedido
        $_SESSION['carrito'][] = [
            'nombre' => $nombre,
            'precio' => $precio,
            'imagen' => $imagen,
            'tipo' => $tipo
        ];

        // Redirigimos al carrito para mostrar los pedidos
        header('Location: carrito.php');
        exit;
    } else {
        echo "Datos inválidos.";
    }
} else {
    echo "Método no permitido.";
}
