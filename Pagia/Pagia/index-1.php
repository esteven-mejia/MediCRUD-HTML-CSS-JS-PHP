<?php
// Conexión
$host = "localhost";
$user = "root";
$password = "";
$baseDatos = "centromedico";

$conexion = new mysqli($host, $user, $password, $baseDatos);

// Variable para el mensaje de alerta
$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["enviar"])) {
    $identificacion = $_POST["identificacion"];
    $nombres = $_POST["nombres"];
    $apellidos = $_POST["apellidos"];
    $fecha = $_POST["fecha"];
    $genero = $_POST["genero"];

    // Verificar si ya existe el paciente
    $verificar = $conexion->prepare("SELECT * FROM pacientes WHERE pacIdentificacion = ?");
    $verificar->bind_param("s", $identificacion);
    $verificar->execute();
    $resultado = $verificar->get_result();

    if ($resultado->num_rows > 0) {
        $mensaje = "⚠️ El paciente con identificación $identificacion ya está registrado.";
    } else {
        $insertar = $conexion->prepare("INSERT INTO pacientes (pacIdentificacion, pacNombres, pacApellidos, pacFechaNacimiento, pacSexo) VALUES (?, ?, ?, ?, ?)");
        $insertar->bind_param("sssss", $identificacion, $nombres, $apellidos, $fecha, $genero);

        if ($insertar->execute()) {
            $mensaje = "✅ Paciente registrado correctamente.";
        } else {
            $mensaje = "❌ Error al registrar paciente: " . $conexion->error;
        }

        $insertar->close();
    }

    $verificar->close();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hospital Vitalis - Cuidado de su Salud</title>
    <link rel="stylesheet" href="styles-3.css">
</head>
<body>

<?php
if ($mensaje != "") {
    $mensaje_js = addslashes($mensaje); // Escapa caracteres especiales para JS
    echo <<<HTML
    <div id="customAlert" style="
        position: fixed;
        top: 20px;
        right: 20px;
        background-color: #323232;
        color: white;
        padding: 15px 25px;
        border-radius: 8px;
        font-family: Arial, sans-serif;
        box-shadow: 0 2px 10px rgba(0,0,0,0.3);
        z-index: 9999;
        opacity: 0;
        transition: opacity 0.4s ease;
        ">
        $mensaje_js
        <button onclick="this.parentElement.style.display='none'" style="
            margin-left: 15px;
            background: transparent;
            border: none;
            color: white;
            font-weight: bold;
            cursor: pointer;
            font-size: 18px;
        ">×</button>
    </div>
    <script>
      const alertBox = document.getElementById('customAlert');
      alertBox.style.opacity = '1'; // Mostrar con efecto
      // Ocultar después de 4 segundos
      setTimeout(() => {
        alertBox.style.opacity = '0';
        setTimeout(() => alertBox.style.display = 'none', 400);
      }, 4000);
    </script>
HTML;
}
?>


    <header class="hero">
        <div class="hero-content">
            <img src="logo.webp" alt="Logo del Hospital Vitalis" class="logo">
            <h1>Hospital Vitalis</h1>
            <p class="tagline">Su bienestar es nuestra prioridad.</p>
            <a href="#formulario-contacto" class="cta-button">Agregar pacientes</a>
            <a href="php/logout.php" class="cta-button">Cerrar sesión</a>
        </div>
    </header>

    <main>
        <section class="intro-section">
            <div class="intro-content">
                <h2><i class="fas fa-heartbeat"></i> Cuidado Integral y Humanizado</h2>
                <p>En Hospital Vitalis, combinamos la excelencia médica con un trato cálido y cercano. Nuestro compromiso es ofrecerle a usted y su familia la mejor atención en un entorno seguro y confortable.</p>
            </div>
        </section>

        <section class="imagen-seccion">
            <img src="medico-familia-doctor-doctorajpg.webp" alt="Doctor atendiendo a un paciente con amabilidad">
            <div class="imagen-texto">
                <h3><i class="fas fa-user-md"></i> Atención Personalizada</h3>
                <p>Nuestros especialistas dedican el tiempo necesario para escucharle y ofrecerle un diagnóstico preciso y un plan de tratamiento adaptado a sus necesidades.</p>
            </div>
        </section>

        <section class="imagen-seccion imagen-derecha">
            <img src="shutterstock-1089540236_38192186_20210723180950.jpg" alt="Sala de espera moderna y cómoda del hospital">
            <div class="imagen-texto">
                <h3><i class="fas fa-microscope"></i> Tecnología de Vanguardia</h3>
                <p>Contamos con equipos de última generación para garantizar diagnósticos fiables y tratamientos efectivos, manteniéndonos a la vanguardia de la innovación médica.</p>
            </div>
        </section>

        <section id="formulario-contacto" class="formulario-seccion">
            <h2>Agregar pacientes</h2>
            <p>Complete el siguiente formulario para ingresar pacientes.</p>
            <form class="formulario-sencillo" action="" method="POST">
                <div class="form-group">
                    <label for="identificacion"><i class="fas fa-user"></i> identificacion:</label>
                    <input type="text" id="identificacion" name="identificacion" placeholder="Ej: 12345678" required>
                </div>
                <div class="form-group">
                    <label for="nombres"><i class="fas fa-envelope"></i>nombres:</label>
                    <input type="text" id="nombres" name="nombres" placeholder="Ej: maria" required>
                </div>
                 <div class="form-group">
                    <label for="apellidos"><i class="fas fa-phone"></i> apellidos:</label>
                    <input type="text" id="apellidos" name="apellidos" placeholder="Ej: martinez" required>
                </div>
                <div class="form-group">
                    <label for="fecha"><i class="fas fa-phone"></i> fecha:</label>
                    <input type="date" id="fecha" name="fecha" placeholder="" required>
                </div>
                <div class="form-group">
                     <label>Genero</label>
                    <select name="genero" required class="generacion">
                        <option value="genero">Seleccione</option>
                        <option value="masculino">Masculino</option>
                        <option value="femenino">Femenino</option>
                    </select>
                </div>
                <div style="display: flex; flex-direction: column; gap: 10px;"><button type="submit" class="submit-button" name="enviar">Agregar pacientes</button>
                <a href ="php/consultar.php" class="boton">Lista de pacientes</a>
                </div>
            </form>
        </section>
    </main>

    <footer class="site-footer">
        <div class="footer-content">
            <img src="logo.webp" alt="Logo del Hospital Vitalis en pie de página" class="footer-logo">
            <div class="footer-info">
                <p><i class="fas fa-map-marker-alt"></i> <strong>Dirección:</strong> Calle de la Salud #123, Colombia</p>
                <p><i class="fas fa-phone"></i> <strong>Teléfono:</strong> +57 (605) 555 1234</p>
                <p><i class="fas fa-envelope"></i> <strong>Email:</strong> info@hospitalvitalis.com</p>
            </div>
            <div class="footer-social">
                <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"><img src="" alt=""></i></a>
                <a href="#" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
                <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2024 Hospital Vitalis. Todos los derechos reservados. Un compromiso con la vida.</p>
        </div>
    </footer>

</body>
</html>