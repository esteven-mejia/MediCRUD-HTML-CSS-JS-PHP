<?php
// registrar_usuario.php

header('Content-Type: application/json');
$input = json_decode(file_get_contents('php://input'), true);

if (!isset($input['login']) || !isset($input['password'])) {
    echo json_encode(['success' => false, 'message' => 'Faltan datos']);
    exit;
}

$login = $input['login'];
$password = md5($input['password']); // ¡En producción usa bcrypt u otro hash más seguro!

$conexion = new mysqli("localhost", "root", "", "centromedico", 3306);

if ($conexion->connect_error) {
    echo json_encode(['success' => false, 'message' => 'Error de conexión']);
    exit;
}

// Verificar si el usuario ya existe
$stmt = $conexion->prepare("SELECT * FROM usuarios WHERE login = ?");
$stmt->bind_param("s", $login);
$stmt->execute();
$resultado = $stmt->get_result();

if ($resultado->num_rows > 0) {
    echo json_encode(['success' => false, 'message' => 'El usuario ya existe']);
    exit;
}

// Insertar nuevo usuario
$stmt = $conexion->prepare("INSERT INTO usuarios (login, password) VALUES (?, ?)");
$stmt->bind_param("ss", $login, $password);

if ($stmt->execute()) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'message' => 'Error al registrar usuario']);
}

$conexion->close();
?>
