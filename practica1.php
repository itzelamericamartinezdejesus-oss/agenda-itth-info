<?php
// práctica 1: prueba de ejecución en servidor estático vs. servidor con PHP
$sistema = "AGENDA-ITTH";
$fechaServidor = date("Y-m-d H:i:s");
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Prueba PHP - <?php echo $sistema; ?></title>
</head>
<body>
  <h1>Prueba de archivo PHP en GitHub Pages</h1>
  <p>Sistema: <?php echo $sistema; ?></p>
  <p>Fecha generada por el servidor: <?php echo $fechaServidor; ?></p>
</body>
</html>