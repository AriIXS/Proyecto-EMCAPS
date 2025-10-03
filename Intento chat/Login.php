<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>INICIO DE SESIÓN</title>

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    body {
      background-color: #f2f2f2;
    }

    .login-container {
      max-width: 400px;
      margin: auto;
      margin-top: 5vh;
      background-color: #ffffff;
      border-radius: 8px;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
      padding: 2.5rem;
    }

    .login-header {
      text-align: center;
      margin-bottom: 1.5rem;
    }

    .login-header img {
      width: 70px;
      height: 70px;
      margin-bottom: 1rem;
    }

    .form-control:focus {
      border-color: #1a73e8;
      box-shadow: 0 0 0 0.2rem rgba(26, 115, 232, 0.25);
    }

    footer {
      margin-top: auto;
    }
  </style>
</head>
<body class="d-flex flex-column min-vh-100">

  <!-- Formulario estilo Gmail -->
  <main class="login-container">
    <div class="login-header">
      <img src="https://ssl.gstatic.com/accounts/ui/avatar_2x.png" alt="Avatar" />
      <h4 class="fw-semibold">Iniciar sesión</h4>
      <p class="text-muted small">Ingresa tu correo de gmail</p>
    </div>

    <form action="Procesar login.php" method="POST">
      <!-- Usuario -->
      <div class="mb-3">
        <label for="usuario" class="form-label">Correo electrónico</label>
        <input type="email" name="usuario" id="usuario" class="form-control" required placeholder="usuario@ejemplo.com">
      </div>

      <!-- Contraseña -->
      <div class="mb-4">
        <label for="contraseña" class="form-label">Contraseña</label>
        <input type="password" name="contraseña" id="contraseña" class="form-control" required placeholder="••••••••">
      </div>

      <div class="d-grid">
        <button type="submit" class="btn btn-primary btn-lg">Iniciar Sesión</button>
      </div>
    </form>
  </main>

  <!-- Footer con redes -->
  <footer class="bg-dark text-white text-center py-4 mt-auto">
    <h5>Síguenos en nuestras redes</h5>
    <div class="mt-3 d-flex justify-content-center gap-3 flex-wrap">
      <a href="https://www.facebook.com/profile.php?id=61559208573244" target="_blank" class="btn btn-primary d-flex align-items-center gap-2">
        <i class="bi bi-facebook"></i> Facebook
      </a>
      <a href="https://www.instagram.com/emcapsemcaps" target="_blank" class="btn btn-danger d-flex align-items-center gap-2">
        <i class="bi bi-instagram"></i> Instagram
      </a>
      <a href="https://wa.me/33640437" target="_blank" class="btn btn-success d-flex align-items-center gap-2">
        <i class="bi bi-whatsapp"></i> WhatsApp
      </a>
    </div>
  </footer>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
