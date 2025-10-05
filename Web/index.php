<?php
$host = getenv('DB_HOST') ?: 'db';
$user = getenv('DB_USER') ?: 'appuser';
$pass = getenv('DB_PASS') ?: 'apppass';
$db   = getenv('DB_NAME') ?: 'pract2';

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

$result = $conn->query("SELECT id, nombre, descripcion FROM items");
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Práctica 2 - Registros</title></head>
<body>
  <h1>Registros de la tabla items</h1>
  <?php
  if ($result && $result->num_rows>0){
      echo "<ul>";
      while($row = $result->fetch_assoc()){
          echo "<li>#{$row['id']} - {$row['nombre']} - {$row['descripcion']}</li>";
      }
      echo "</ul>";
  } else {
      echo "<p>No hay registros</p>";
  }
  $conn->close();
  ?>
</body>
</html>