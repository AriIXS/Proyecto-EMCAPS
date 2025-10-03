<?php
require_once "config.php"; //conexión a la base de datos
session_start();

$usuario = $_POST['usuario'];
$clave = $_POST['contraseña'];

// Verificar si el correo ya tiene una cuenta
$stmt = $mysqli->prepare("SELECT id, nombre, email, contraseña, rol FROM usuarios WHERE email = ?");
$stmt->bind_param("s", $usuario);
$stmt->execute();
$resultado = $stmt->get_result();

if ($resultado->num_rows === 1) {
    $usuario_data = $resultado->fetch_assoc();

    // Verifica la contraseña
    if (password_verify($clave, $usuario_data['contraseña'])) {
        // Iniciar sesión
        $_SESSION['usuario_id'] = $usuario_data['id'];
        $_SESSION['nombre'] = $usuario_data['nombre'];
        $_SESSION['rol'] = $usuario_data['rol'];

if ($usuario_data['rol'] === 'admin') {
    echo "<script>
        alert('Inicio de sesión exitoso. ¡Bienvenido ADMIN {$usuario_data['nombre']}!');
        window.location.href = 'FormAdm.php';
    </script>";
} else if ($usuario_data['rol'] === 'cliente') {
    echo "<script>
        alert('Inicio de sesión exitoso. ¡Bienvenido {$usuario_data['nombre']}!');
        window.location.href = '../Menú Principal/Menú cliente.php';
    </script>";
} else {
    echo "<script>
        alert('Rol no reconocido. Contacta al administrador.');
        window.location.href = 'Login.php';
    </script>";
}
    } else {
        // Contraseña incorrecta
        echo "<script>
            alert('Contraseña incorrecta. Intenta de nuevo.');
            window.location.href = 'Login.php';
        </script>";
    }
} else {
    // Si no tiene una cuenta lo lleva a crear una
    echo "<script>
        alert('Correo no registrado. ¿Quieres crear una cuenta?');
        window.location.href = 'registro.php';
    </script>";
}
?>
