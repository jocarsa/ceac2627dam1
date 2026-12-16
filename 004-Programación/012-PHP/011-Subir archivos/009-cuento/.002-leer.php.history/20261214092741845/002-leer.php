<!doctype html>
<html lang="es">
  <head>
    <meta charset="utf-8">
  </head>
  <body>

    <?php

      // Nos conectamos a la base de datos
      $basededatos = new SQLite3('fotos.db');

      // Le pedimos algo a la base de datos
      $resultado = $basededatos->query("SELECT * FROM fotosypersonas");

      // Devolvemos el resultado en pantalla
      while ($fila = $resultado->fetchArray(SQLITE3_ASSOC)) {
          // Fila es un array asi que lo vomitamos en pantalla
          var_dump($fila);
      }

      // Y cerramos la conexión
      $basededatos->close();

      ?>

  </body>
</html>