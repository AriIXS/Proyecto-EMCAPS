<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
</head>
<body>
    <h1>INICIO DE SESIÓN<h1>
    <h1>EMCAPS<h1>
    <form action="procesar_login.php" method="POST">
        
        <!-- ingreso de usuario -->
        <div data-mdb-input-init class="form-outline mb-4">
            <input type"text" name="usuario" id="form3Example3" class="form-control"/>
            <label class="form-label" for="form3Example4">Usuario</label>
        </div>
        
        <!-- ingreso de contraseña -->
        <div data-mdb-input-init class="form-outline mb-4">        
            <input type="password" name="contraseña" id ="form3Example4" class="form-control"/>
            <label class="form-label" for="form3Example4">Contraseña</label>
        </div>

        <button type="submit" data-mdb-button-init data-mdb-ripple-init class="btn btn_primary btn-block mb-4">Ingresar</button>
    </form>
        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTdo_7Q0wabPFG6n4T43c4XXfx9T1GeUeQvgA&s" class="w-100 rounded-4 shadow-4"
</body>
</html>