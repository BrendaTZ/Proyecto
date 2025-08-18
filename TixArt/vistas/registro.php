<?php
session_start();
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Regístrate - TixArt</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Lobster&family=Merriweather&display=swap" rel="stylesheet">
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

    .registro-container {
      min-height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      padding: 30px;
    }

    .card {
      background-color: rgba(255, 255, 255, 0.9);
      border: 2px solid #f4a261;
      border-radius: 15px;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.6);
      padding: 40px;
      width: 100%;
      max-width: 450px;
    }

    .card h3 {
      font-family: 'Lobster', cursive;
      color: #f4a261;
      text-align: center;
      margin-bottom: 30px;
      text-shadow: 2px 2px 4px #000;
      font-size: 2.2rem;
    }

    .form-label {
      font-weight: bold;
      color: #3e2f2f;
      margin-bottom: 8px;
    }

    .form-control {
      background-color: rgba(255, 255, 255, 0.9);
      border: 1px solid #f4a261;
      border-radius: 8px;
      padding: 12px;
      margin-bottom: 15px;
    }

    .form-control:focus {
      border-color: #e76f51;
      box-shadow: 0 0 0 0.2rem rgba(244, 162, 97, 0.25);
    }

    .form-control::placeholder {
      color: #666;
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
      color: #3e2f2f;
    }

    .captcha-container {
      text-align: center;
      margin: 20px 0;
    }

    .captcha-img {
      border-radius: 8px;
      box-shadow: 0 2px 8px rgba(244, 162, 97, 0.3);
      margin-top: 10px;
      cursor: pointer;
      width: 100%;
      height: auto;
    }

    .error-message {
      background-color: rgba(220, 53, 69, 0.1);
      border: 1px solid #dc3545;
      color: #dc3545;
      padding: 10px;
      border-radius: 5px;
      margin-bottom: 15px;
      text-align: center;
    }

    .success-message {
      background-color: rgba(25, 135, 84, 0.1);
      border: 1px solid #198754;
      color: #198754;
      padding: 10px;
      border-radius: 5px;
      margin-bottom: 15px;
      text-align: center;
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

    .password-requirements {
      font-size: 0.85em;
      color: #3e2f2f;
      margin-top: 5px;
    }
  </style>
</head>
<body>
  <div class="registro-container">
    <div class="card">
      <h3>Regístrate</h3>
      <form action="../controladores/registro.php" method="POST">
        <div class="mb-3">
          <label for="username" class="form-label">Nombre Completo:</label>
          <input type="text" name="username" id="username" class="form-control" required
                 placeholder="Ingresa tu nombre completo"
                 value="<?php echo isset($_SESSION['temp_username']) ? htmlspecialchars($_SESSION['temp_username']) : ''; ?>"/>
        </div>
        <div class="mb-3">
          <label for="email" class="form-label">Correo Electrónico:</label>
          <input type="email" name="email" id="email" class="form-control" required
                 placeholder="ejemplo@correo.com"
                 value="<?php echo isset($_SESSION['temp_email']) ? htmlspecialchars($_SESSION['temp_email']) : ''; ?>"/>
        </div>
        <div class="mb-3">
          <label for="password" class="form-label">Contraseña:</label>
          <input type="password" name="password" id="password" class="form-control" required
                 placeholder="Mínimo 6 caracteres" minlength="6"/>
          <div class="password-requirements">
            • Mínimo 6 caracteres<br>
            • Se recomienda usar mayúsculas, minúsculas y números
          </div>
        </div>
        <div class="mb-3">
          <label for="confirm_password" class="form-label">Confirmar Contraseña:</label>
          <input type="password" name="confirm_password" id="confirm_password" class="form-control" required
                 placeholder="Repite tu contraseña"/>
        </div>
        <div class="form-check mb-3">
          <input type="checkbox" class="form-check-input" id="showPassword">
          <label class="form-check-label" for="showPassword">Mostrar Contraseñas</label>
        </div>
        <div class="mb-3 captcha-container">
          <label for="captcha" class="form-label">Introduce el código:</label>
          <input type="text" name="captcha" id="captcha" class="form-control" required
                 placeholder="Escribe el texto de la imagen"/>
         <img src="../controladores/captcha.php" alt="CAPTCHA" class="captcha-img" id="captcha-image"/>
          <small class="refresh-captcha" onclick="refreshCaptcha()">🔄 Refrescar código</small>
        </div>
        <button type="submit" class="btn btn-naranja w-100 mt-3">Registrarse</button>
        <a href="login_form.php" class="btn btn-secondary w-100 mt-2">Ya tengo cuenta, Iniciar Sesión</a>
        <a href="index.php" class="btn btn-secondary w-100 mt-2">Volver al Inicio</a>
      </form>
    </div>
  </div>
  <script>
    // Mostrar/ocultar contraseñas
    const showPasswordCheckbox = document.getElementById('showPassword');
    const passwordInput = document.getElementById('password');
    const confirmPasswordInput = document.getElementById('confirm_password');

    showPasswordCheckbox.addEventListener('change', function() {
      const type = this.checked ? 'text' : 'password';
      passwordInput.type = type;
      confirmPasswordInput.type = type;
    });

    // Validar que las contraseñas coincidan
    confirmPasswordInput.addEventListener('input', function() {
      if (passwordInput.value !== confirmPasswordInput.value) {
        confirmPasswordInput.setCustomValidity('Las contraseñas no coinciden');
      } else {
        confirmPasswordInput.setCustomValidity('');
      }
    });

    // Refrescar CAPTCHA
    function refreshCaptcha() {
      const captchaImage = document.getElementById('captcha-image');
      captchaImage.src = '../controladores/captcha.php?' + Date.now();
      document.getElementById('captcha').value = '';
    }
    // Limpiar datos temporales de sesión
    <?php
    unset($_SESSION['temp_username'], $_SESSION['temp_email']);
    ?>
  </script>
</body>
</html>