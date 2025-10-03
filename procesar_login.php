<?php

$conexion = mysqli_connect("localhost", "root", "", "db_EMCAPS");
$usuario = $_POST['usuario'];
$contraseña = $_POST['contraseña'];

$sql = "SELECT u.usuario, r.nombre_rol
                FROM l_admin u
                INNER JOIN tb_roles r ON u.rol_id = r.id
                WHERE u.usuario = '$usuario' AND u.contraseña = '$contraseña'";
$resultado = mysqli_query($conexion, $sql);

if (mysqli_num_rows($resultado)>0){

    $filas = mysqli_fetch_assoc($resultado);
    $nombre = $filas['usuario'];
    $rol = $filas['nombre_rol'];

    echo "BIENVENIDO, $nombre";

    echo "<p>Has accedido como <strong>$rol</strong.</p>";

    if($rol == 'admin'){
        header("location: FormAdm.php");
    }
    if ($rol == 'cliente'){
        header("location: FormCliente.php");
    }
    //header("location: index.php"); Será para direccionar luego de validar 
}else{
    echo "usuario o contraseña incorrectos";
}

?>