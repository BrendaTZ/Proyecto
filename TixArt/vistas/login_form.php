<?php
session_start();
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Iniciar sesión</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Lobster&display=swap" rel="stylesheet">
  <style>
     body {
      font-family: 'Merriweather', serif;
      background-color: #3e2f2f;
      background-image: url('https://rafaelgj.org/brendatzompantzi/TixArt/images/auditorio.jpeg');
      background-size: cover;
      background-attachment: fixed;
      background-position: center;
      min-height: 100vh;
      margin: 0;
    }


    .login-container {
      min-height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      padding: 30px;
    }

    .card {
      background-color: white; /* Fondo blanco para el recuadro */
      border: 1px solid #ddd;
      border-radius: 15px;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
      padding: 30px;
      width: 100%;
      max-width: 400px;
    }

    .card h3 {
      font-family: 'Lobster', cursive;
      color: #f4a261;
      text-align: center;
      margin-bottom: 20px;
      text-shadow: 1px 1px 2px #000;
    }

    .form-label {
      font-weight: bold;
      color: #333;
    }

    .form-control {
      background-color: rgba(255, 255, 255, 0.9);
      border: 1px solid #ced4da;
      border-radius: 8px;
      padding: 12px;
      margin-bottom: 15px;
    }

    .form-control:focus {
      border-color: #f4a261;
      box-shadow: 0 0 0 0.2rem rgba(244, 162, 97, 0.25);
    }

    .form-control::placeholder {
      color: #d2bba5;
      font-style: italic;
    }

    .btn-naranja {
      background-color: #f4a261;
      color: #3e2f2f;
      font-weight: bold;
      border: none;
      border-radius: 25px;
      padding: 12px 24px;
      transition: all 0.3s ease;
    }

    .btn-naranja:hover {
      background-color: #e76f51;
      color: white;
      transform: translateY(-2px);
    }

    .btn-secondary {
      background-color: rgba(108, 117, 125, 0.8);
      color: white;
      border: none;
      border-radius: 25px;
      padding: 12px 24px;
      transition: all 0.3s ease;
      display: block;
      text-align: center;
      margin-top: 10px;
    }

    .btn-secondary:hover {
      background-color: rgba(108, 117, 125, 1);
      transform: translateY(-2px);
    }

    .form-check-label {
      color: #333;
    }

    .captcha-container {
      text-align: center;
      margin: 20px 0;
    }

    .captcha-img {
      margin-top: 10px;
      border-radius: 5px;
      box-shadow: 0 0 5px #f4a261;
    }

    .refresh-captcha {
      color: #f4a261;
      font-size: 0.9em;
      cursor: pointer;
      text-decoration: underline;
      display: block;
      margin-top: 10px;
    }

    .refresh-captcha:hover {
      color: #e76f51;
    }
  </style>
</head>
<body>
  <div class="login-container">
    <div class="card">
      <h3>Iniciar sesión</h3>
      <form action="../controladores/login.php" method="POST">
        <div class="mb-3">
          <label for="nombre" class="form-label">Nombre:</label>
          <input type="text" name="nombre" id="nombre" class="form-control" required placeholder="Tu nombre completo" value="<?php echo isset($_SESSION['temp_nombre']) ? htmlspecialchars($_SESSION['temp_nombre']) : ''; ?>" />
        </div>
        <div class="mb-3">
          <label for="email" class="form-label">Correo Electrónico:</label>
          <input type="email" name="email" id="email" class="form-control" required placeholder="ejemplo@correo.com" />
        </div>
        <div class="mb-3">
          <label for="password" class="form-label">Contraseña:</label>
          <input type="password" name="password" id="password" class="form-control" required placeholder="Tu contraseña" />
        </div>
        <div class="form-check mb-3">
          <input type="checkbox" class="form-check-input" id="showPassword" />
          <label class="form-check-label" for="showPassword">Mostrar Contraseña</label>
        </div>
        <div class="mb-3 captcha-container">
          <label for="captcha" class="form-label">Introduce el código:</label>
          <input type="text" name="captcha" id="captcha" class="form-control" required placeholder="Escribe el texto de la imagen" />
          <img src="../controladores/captcha.php" alt="CAPTCHA" class="captcha-img w-100" id="captcha-image" />
          <small class="refresh-captcha" onclick="refreshCaptcha()">🔄 Refrescar código</small>
        </div>
        <button type="submit" class="btn btn-naranja w-100 mt-2">Iniciar sesión</button>
        <a href="registro.php" class="btn btn-secondary w-100 mt-2">No tengo cuenta, Regístrate</a>
        <a href="index.php" class="btn btn-secondary w-100 mt-2">Volver al Panel Principal</a>
      </form>
    </div>
  </div>
  <script>
    const showPasswordCheckbox = document.getElementById('showPassword');
    const passwordInput = document.getElementById('password');
    showPasswordCheckbox.addEventListener('change', function () {
      passwordInput.type = this.checked ? 'text' : 'password';
    });

    function refreshCaptcha() {
      const captchaImage = document.getElementById('captcha-image');
      captchaImage.src = '../controladores/captcha.php?' + Date.now();
      document.getElementById('captcha').value = '';
    }
  </script>
</body>
</html>
