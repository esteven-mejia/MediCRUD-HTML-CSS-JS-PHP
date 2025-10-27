<?php
require "conexion.php";

$conexion = new mysqli($host, $user, $password, $baseDatos);

// Verificar si se recibió un ID
if (!isset($_GET['id'])) {
    echo "ID de paciente no especificado.";
    exit;
}

$id = $_GET['id'];

// Si se envió el formulario
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombres = $_POST['nombres'];
    $apellidos = $_POST['apellidos'];
    $fechaNacimiento = $_POST['fechaNacimiento'];
    $sexo = $_POST['sexo'];

    $sql = "UPDATE pacientes SET 
                pacNombres = ?, 
                pacApellidos = ?, 
                pacFechaNacimiento = ?, 
                pacSexo = ?
            WHERE pacIdentificacion = ?";

    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("sssss", $nombres, $apellidos, $fechaNacimiento, $sexo, $id);

    if ($stmt->execute()) {
        header("Location: consultar.php");
        exit;
    } else {
        echo "Error al actualizar: " . $stmt->error;
    }
}


// Consultar datos actuales
$sql = "SELECT * FROM pacientes WHERE pacIdentificacion = ?";
$stmt = $conexion->prepare($sql);
$stmt->bind_param("s", $id);
$stmt->execute();
$resultado = $stmt->get_result();

if ($resultado->num_rows == 0) {
    echo "Paciente no encontrado.";
    exit;
}

$paciente = $resultado->fetch_assoc();
?>

<h1>Editar Paciente</h1>

<form method="POST">
    <label>Identificación (no editable):</label><br>
    <input type="text" name="identificacion" value="<?php echo $paciente['pacIdentificacion']; ?>" readonly><br><br>

    <label>Nombres:</label><br>
    <input type="text" name="nombres" value="<?php echo $paciente['pacNombres']; ?>" required><br><br>

    <label>Apellidos:</label><br>
    <input type="text" name="apellidos" value="<?php echo $paciente['pacApellidos']; ?>" required><br><br>

    <label>Fecha de Nacimiento:</label><br>
    <input type="date" name="fechaNacimiento" value="<?php echo $paciente['pacFechaNacimiento']; ?>" required><br><br>

    <label>Sexo:</label><br>
   <select name="sexo" required>
    <option value="Masculino" <?php if ($paciente['pacSexo'] == 'Masculino') echo 'selected'; ?>>Masculino</option>
    <option value="Femenino" <?php if ($paciente['pacSexo'] == 'Femenino') echo 'selected'; ?>>Femenino</option>
</select>


    <button type="submit">Guardar Cambios</button>
    <a class="cancelar" href="consultar.php">Cancelar</a>
</form>
<style>
/* Contenedor general del formulario */
body {
    background-color: #e0f7fa; /* Azul claro más sutil para el fondo general */
    margin: 0;
    padding: 0;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

form {
    max-width: 500px;
    margin: 40px auto;
    padding: 25px;
    background: #e0f7fa; /* Fondo azul cielo muy suave */
    border: 1px solid #b2ebf2;
    border-radius: 10px;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

/* Título del formulario */
h1 {
    text-align: center;
    color: #0077b6;
    margin-bottom: 20px;
}

/* Etiquetas */
label {
    display: block;
    margin-top: 15px;
    margin-bottom: 5px;
    font-weight: 600;
    color: #004d66;
}

/* Campos de entrada */
input[type="text"],
input[type="date"],
select {
    width: 100%;
    padding: 10px;
    border: 1px solid #ccc;
    border-radius: 6px;
    box-sizing: border-box;
    font-size: 14px;
    transition: border-color 0.3s ease;
}

/* Efecto al enfocar campos */
input:focus, select:focus {
    border-color: #4fc3f7;
    outline: none;
}

/* Botón guardar (verde moderno) */
button[type="submit"] {
    background-color: #4fc3f7; /* Azul cielo */
    color: white;
    padding: 10px 20px;
    margin-top: 25px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    font-size: 15px;
    width: 100%;
    transition: background-color 0.3s ease;
}

button[type="submit"]:hover {
    background-color: #01579b; /* Azul oscuro al pasar el mouse */
}

/* Botón cancelar o volver */
a.cancelar {
    display: block;
    text-align: center;
    margin-top: 15px;
    background-color: #e53935;
    color: white;
    text-decoration: none;
    padding: 10px;
    border-radius: 6px;
    font-weight: bold;
    transition: background-color 0.3s ease;
}

a.cancelar:hover {
    background-color: #b71c1c;
}
</style>
