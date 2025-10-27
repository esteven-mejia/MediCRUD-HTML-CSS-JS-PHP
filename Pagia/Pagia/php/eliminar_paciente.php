<?php

require "conexion.php"; 

$conexion = new mysqli($host, $user, $password, $baseDatos);
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo "ID de paciente no especificado.";
    exit; 
}

$id_paciente = $_GET['id'];



$sql = "DELETE FROM pacientes WHERE pacIdentificacion = ?";


$stmt = $conexion->prepare($sql);

if ($stmt === false) {
    die("Error al preparar la consulta: " . $conexion->error);
}


$stmt->bind_param("s", $id_paciente);


if ($stmt->execute()) 
   
    if ($stmt->affected_rows > 0) {
        
        header("Location: consultar.php?mensaje=eliminado");
        exit();
    } else {
        
        header("Location: consultar.php?mensaje=no_encontrado");
        exit();
    }
