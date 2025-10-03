<?php
session_start();

// Verificamos que haya datos recibidos
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST['nombre'] ?? '';
    $precio = $_POST['precio'] ?? 0;
    $imagen = $_POST['imagen'] ?? '';
    $tipo = $_POST['tipo'] ?? '';

    if ($nombre && $precio && $imagen) {
        if (!isset($_SESSION['carrito'])) {
            $_SESSION['carrito'] = [];
        }

        // para añadir el nuevo pedido
        $_SESSION['carrito'][] = [
            'nombre' => $nombre,
            'precio' => $precio,
            'imagen' => $imagen,
            'tipo' => $tipo
        ];

        // ir al carrito para mostrar los pedidos
        header('Location: carrito.php');
        exit;
    } else {
        echo "Datos inválidos.";
    }
} else {
    echo "Método no permitido.";
}
