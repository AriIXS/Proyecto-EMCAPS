<?php
require_once "config.php";

$usuario_id = $_POST['usuario_id'];
$producto = $_POST['producto'];
$cantidad = $_POST['cantidad'];
$email = $_POST['email'];
$nombre = $_POST['nombre'];

// Insertar el pedido en la base de datos
$stmt = $mysqli->prepare("INSERT INTO pedidos (usuario_id, producto, cantidad) VALUES (?, ?, ?)");
$stmt->bind_param("isi", $usuario_id, $producto, $cantidad);
$stmt->execute();
$stmt->close();

// Enviar correo de confirmación (EmailJS)
?>
<script src="https://cdn.emailjs.com/dist/email.min.js"></script>

<script src="https://cdn.emailjs.com/dist/email.min.js"></script>
<script>
    (function(){
        emailjs.init("fn-X70S7PIiTFtXkk"); // Reemplaza con tu ID de EmailJS
    })();

    emailjs.send("service_1wqzw7l", "template_7o2673k", {
        to_name: "<?php echo $nombre; ?>",
        to_email: "<?php echo $email; ?>",
        producto: "<?php echo $producto; ?>",
        cantidad: "<?php echo $cantidad; ?>"
    }).then(function(response) {
        alert("Pedido confirmado. Revisa tu correo.");
        window.location.href = "dashboard.php";
    }, function(error) {
        alert("Error al enviar el correo.");
    });
</script>
