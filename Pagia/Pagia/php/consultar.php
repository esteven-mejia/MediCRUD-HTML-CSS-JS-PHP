<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Lista de Pacientes</title>
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      margin: 0;
      padding: 20px;
      background-color: #e0f7fa;
      color: #333;
    }

    h1 {
      text-align: center;
      color: #0077b6;
      margin-bottom: 10px;
    }

    h4 {
      text-align: center;
      color: #0077b6;
      margin-bottom: 10px;
    }

    .filtros {
      text-align: center;
      margin-bottom: 20px;
    }

    .filtros input {
      padding: 8px;
      width: 50%;
      border-radius: 6px;
      border: 1px solid #ccc;
      font-size: 1rem;
    }

    .filtros button {
      padding: 5px 10px;
      margin: 2px;
      border-radius: 4px;
      border: none;
      background-color: #4fc3f7;
      color: white;
      cursor: pointer;
    }

    .filtros button:hover {
      background-color: #0288d1;
    }

    table {
      width: 90%;
      margin: 0 auto;
      border-collapse: collapse;
      background-color: #ffffff;
      border-radius: 10px;
      overflow: hidden;
      box-shadow: 0 5px 12px rgba(0, 0, 0, 0.1);
    }

    th {
      background-color: #b2ebf2;
      color: #004d66;
      padding: 14px 16px;
      text-align: left;
      font-size: 1rem;
    }

    td {
      padding: 12px 16px;
      text-align: left;
      border-bottom: 1px solid #d9f5fa;
    }

    tr:nth-child(odd) {
      background-color: #f0fdff;
    }

    tr:hover {
      background-color: #0288d1;
      color: white;
    }

    .btn {
      display: inline-block;
      padding: 8px 16px;
      border-radius: 6px;
      text-decoration: none;
      font-weight: 600;
      transition: background-color 0.3s ease, transform 0.2s ease;
      cursor: pointer;
      border: none;
      font-size: 0.95rem;
      white-space: nowrap;
      margin-right: 5px;
    }

    .btn-edit {
      background-color: #4fc3f7;
      color: white;
    }

    .btn-edit:hover {
      background-color: #01579b;
    }

    .btn-delete {
      background-color: #e53935;
      color: white;
    }

    .btn-delete:hover {
      background-color: #b71c1c;
    }

    .btn-back {
      background-color: #4fc3f7;
      color: white;
      display: block;
      width: fit-content;
      margin: 30px auto 0;
      padding: 10px 20px;
      text-align: center;
    }

    .btn-back:hover {
      background-color: #0288d1;
    }
  </style>
</head>
<body>
  <h1>Lista de Pacientes</h1>

  <div class="filtros">
    <input type="text" id="buscarInput" placeholder="Buscar en la tabla...">
    <div id="letrasFiltro" style="margin-top: 10px;">
      <h4>Busqueda por nombre</h4>
      <button onclick="filtrarPorLetra('')">Todos</button>
      <script>
        for (let i = 65; i <= 90; i++) {
          let letra = String.fromCharCode(i);
          document.write('<button onclick="filtrarPorLetra(\'' + letra + '\')">' + letra + '</button>');
        }
      </script>
    </div>
  </div>

<?php
require "conexion.php";

$conexion = new mysqli($host, $user, $password, $baseDatos);

$sql = "SELECT * FROM pacientes";
$resultado = $conexion->query($sql);
if ($resultado->num_rows > 0) {
    echo "<table id='tablaPacientes' border='1' cellpadding='6' cellspacing='0'>";
    echo "<tr>
            <th>#</th>
            <th>Identificación</th>
            <th>Nombres</th>
            <th>Apellidos</th>
            <th>Fecha de Nacimiento</th>
            <th>Sexo</th>
            <th>Acciones</th>
          </tr>";

    $i = 1;
    while ($datos = $resultado->fetch_array()) {
        $id = $datos['pacIdentificacion'];

        echo "<tr>";
        echo "<td>$i</td>";
        echo "<td>{$datos['pacIdentificacion']}</td>";
        echo "<td>{$datos['pacNombres']}</td>";
        echo "<td>{$datos['pacApellidos']}</td>";
        echo "<td>{$datos['pacFechaNacimiento']}</td>";
        echo "<td>{$datos['pacSexo']}</td>";
        echo "<td>
                <a class='btn btn-edit' href='editar_paciente.php?id=$id'>Editar</a>
                <a class='btn btn-delete'
                   href='eliminar_paciente.php?id=$id'
                   onclick=\"return confirm('¿Seguro que deseas eliminar al paciente?');\">
                   Eliminar
                </a>
              </td>";
        echo "</tr>";
        $i++;
    }
    echo "</table>";
} else {
    echo "No se encontraron pacientes.";
}

echo "<br><br>
      <a class='btn btn-back' href='/PAGIA/Pagia/Pagia/index-1.php'>Volver al formulario</a>";
?>

<script>
  const inputBuscar = document.getElementById('buscarInput');
  const tabla = document.getElementById('tablaPacientes');
  let filtroLetra = '';

  inputBuscar.addEventListener('keyup', filtrarTabla);

  function filtrarPorLetra(letra) {
    filtroLetra = letra;
    filtrarTabla();
  }

  function filtrarTabla() {
    const filtroTexto = inputBuscar.value.toLowerCase();
    const filas = tabla.querySelectorAll('tr');

    filas.forEach((fila, index) => {
      if (index === 0) return; // saltar encabezado

      const celdas = fila.querySelectorAll('td');
      const textoFila = fila.textContent.toLowerCase();
      const nombre = celdas[2]?.textContent.trim().toLowerCase() || '';
      const apellido = celdas[3]?.textContent.trim().toLowerCase() || '';

      const coincideTexto = textoFila.includes(filtroTexto);
      const coincideLetra = !filtroLetra || nombre.startsWith(filtroLetra.toLowerCase()) || apellido.startsWith(filtroLetra.toLowerCase());

      fila.style.display = coincideTexto && coincideLetra ? '' : 'none';
    });
  }
</script>

</body>
</html>
