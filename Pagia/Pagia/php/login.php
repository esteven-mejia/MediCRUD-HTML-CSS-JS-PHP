<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <title>Inicio de sesión</title>
  <style>
    body {
      margin: 0;
      padding: 0;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: linear-gradient(135deg, #aee1f9, #d4f1ff);
      height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    form {
      background-color: white;
      padding: 40px 30px;
      border-radius: 12px;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
      width: 100%;
      max-width: 400px;
    }

    h1 {
      text-align: center;
      margin-bottom: 30px;
      color: #007acc;
    }

    label {
      display: block;
      margin-bottom: 8px;
      color: #333;
      font-weight: 600;
    }

    input[type="text"],
    input[type="password"] {
      width: 100%;
      padding: 12px;
      margin-bottom: 20px;
      border: 1px solid #ccc;
      border-radius: 8px;
      font-size: 14px;
      transition: border-color 0.3s;
    }

    input[type="text"]:focus,
    input[type="password"]:focus {
      border-color: #00aaff;
      outline: none;
    }

    .boton {
      width: 100%;
      background-color: #00aaff;
      color: white;
      padding: 12px;
      border: none;
      border-radius: 8px;
      font-size: 16px;
      font-weight: bold;
      cursor: pointer;
      transition: background-color 0.3s ease;
    }

    .boton:hover {
      background-color: #007acc;
    }

    .boton-secundario {
  background-color: #00aaff;
  width: 100%;               /* ocupa todo el ancho disponible */
  max-width: 395px;          /* pero no más de 380px */
  margin: 10px auto;
  text-align: center;
  display: block;
  text-decoration: none;
  padding: 12px;
  border-radius: 8px;
  color: white;
  font-size: 16px;
  font-weight: bold;
  transition: background-color 0.3s ease;
  box-sizing: border-box;   /* asegura que el padding no desborde */
}


.boton-secundario:hover {
  background-color: #007acc;
}

/* Estilo para inputs de SweetAlert */
.swal2-input {
  border: 2px solid #00aaff;
  border-radius: 8px;
  padding: 12px;
  font-size: 16px;
  font-family: 'Segoe UI', sans-serif;
  background-color: #f0fbff;
  color: #333;
  width: 90% !important; /* Por defecto es 100% */
  max-width: 400px;      /* Puedes ajustar esto */
  margin: 10px auto; 
}

.swal2-input::placeholder {
  color: #888;
}

.swal2-popup {
  border-radius: 12px;
  box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
  font-family: 'Segoe UI', sans-serif;
}



    @media (max-width: 500px) {
      form {
        padding: 30px 20px;
      }

    .boton-secundario {
    font-size: 15px;
    padding: 10px;
  }
    }
  </style>
</head>
<body>
  <form id="form1" name="form1" method="POST" action="">
    <h1>Inicio de sesión</h1>

    <label for="login">Usuario</label>
    <input name="login" type="text" id="login" required>

    <label for="password">Password</label>
    <input name="password" type="password" id="password" required>

    <input type="submit" class="boton" name="envia" value="Ingresar">

    <a href="#" id="registrarBtn" class="boton boton-secundario">Registrar usuario</a>


</form>
  </form>
</body>
</html>



<?php
session_start();

// Conexión a la base de datos
$conexion = new mysqli("localhost", "root", "", "centromedico", 3306);
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["envia"])) {
    $login = $_POST["login"];
    $password = md5($_POST["password"]);

    $sql = "SELECT * FROM usuarios WHERE login = '$login' AND password = '$password'";
    $resultado = $conexion->query($sql);

    if ($resultado->num_rows == 1) {
        $_SESSION['usuario'] = $login;
        echo "
        <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Bienvenido',
                text: 'Inicio de sesión exitoso',
                confirmButtonText: 'Continuar',
                confirmButtonColor: '#3085d6'
            }).then(() => {
                window.location.href = '../index-1.php';
            });
        </script>";
        exit();
    } else {
        echo "
        <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Usuario o contraseña incorrectos',
                confirmButtonText: 'Intentar de nuevo',
                confirmButtonColor: '#d33'
            }).then(() => {
                window.history.back();
            });
        </script>";
    }
}

$conexion->close();
?>
<script>
document.getElementById("registrarBtn").addEventListener("click", function(e) {
  e.preventDefault(); // evitar redirección

  Swal.fire({
    title: 'Registrar nuevo usuario',
    html:
      '<input id="swal-login" class="swal2-input" placeholder="Nombre de usuario">' +
      '<input id="swal-password" type="password" class="swal2-input" placeholder="Contraseña">',
    focusConfirm: false,
    showCancelButton: true,
    confirmButtonText: 'Registrar',
    cancelButtonText: 'Cancelar',
    preConfirm: () => {
      const login = document.getElementById('swal-login').value;
      const password = document.getElementById('swal-password').value;

      if (!login || !password) {
        Swal.showValidationMessage('Por favor, completa ambos campos');
        return false;
      }

      // Enviar datos vía fetch a PHP
      return fetch('registrar_usuario.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ login, password })
      })
      .then(response => response.json())
      .catch(error => {
        Swal.showValidationMessage('Error al registrar usuario');
        console.error('Error:', error);
      });
    }
  }).then((result) => {
    if (result.isConfirmed && result.value && result.value.success) {
      Swal.fire('¡Registrado!', 'Usuario creado correctamente', 'success');
    } else if (result.value && !result.value.success) {
      Swal.fire('Error', result.value.message, 'error');
    }
  });
});
</script>
