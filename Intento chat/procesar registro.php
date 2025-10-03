<?php
require_once "config.php";

// Captura los datos del formulario
$nombre = $_POST['nombre'];
$email = $_POST['email'];
$clave = password_hash($_POST['clave'], PASSWORD_DEFAULT);
$rol = 'cliente';

// Verifica si ya existe
$stmt = $mysqli->prepare("SELECT id FROM usuarios WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
echo "<script>
    if(confirm('Este correo ya está registrado. ¿Quieres ir a iniciar sesión?')) {
        window.location.href = 'Login.php';
    } else {
        window.location.href = 'registro.php';
    }
</script>";
exit;

}
$stmt->close();

// Inserta el nuevo usuario
$stmt = $mysqli->prepare("INSERT INTO usuarios (nombre, email, contraseña, rol) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssss", $nombre, $email, $clave, $rol);
$stmt->execute();
$stmt->close();

// Envía correo de bienvenida con EmailJS desde JS
?>


<script src="https://cdn.jsdelivr.net/npm/@emailjs/browser@3/dist/email.min.js"></script>
<script>
    (function() {
        emailjs.init("fn-X70S7PIiTFtXkk"); // Tu Public Key
    })();

    emailjs.send("service_1wqzw7l", "template_c0rw747", {
        to_name: "<?php echo $nombre; ?>",
        to_email: "<?php echo $email; ?>",
        message: "¡Hola <?php echo $nombre; ?>! Tu cuenta ha sido creada con éxito."
    }).then(function(response) {
        alert("Registro exitoso. Revisa tu correo.");
        window.location.href = "../Menú principal/Menú cliente.php";
    }, function(error) {
        console.log("Error al enviar el correo:", error);
        alert("Error al enviar el correo.");
        window.location.href = "Hacer pedido.php";
    });
</script>
