<!doctype html>
<html lang="es">
  <head>
    <meta charset="utf-8">
  </head>
  <body>

    <form method="POST" enctype="multipart/form-data">

      <label for="nombre">Introduce el nombre del cuento</label>
      <input type="text" name="nombre" id="nombre" required>

      <label for="paginas">Introduce las páginas del cuento</label>
      <input type="file" name="paginas[]" id="paginas" multiple required>

      <input type="submit">

    </form>

    <?php
      if($_SERVER["REQUEST_METHOD"] == "POST"){

        // Unix epoch
        $epoca = date("U");

        // Nos conectamos a la base de datos
        $basededatos = new SQLite3("fotos.db");

        // Recorremos todos los archivos recibidos
        for($i = 0; $i < count($_FILES["paginas"]["name"]); $i++){

          if($_FILES["paginas"]["error"][$i] != UPLOAD_ERR_OK){
            continue;
          }

          // Construimos el nombre del archivo
          $archivo = $epoca."_".$i."_".basename(
            $_FILES["paginas"]["name"][$i]
          );

          // Movemos el archivo a la carpeta
          if(move_uploaded_file(
            $_FILES["paginas"]["tmp_name"][$i],
            "fotos/".$archivo
          )){

            // Insertamos el registro en la base de datos
            $consulta = $basededatos->prepare("
              INSERT INTO fotosypersonas VALUES(
                NULL,
                :nombre,
                :archivo
              )
            ");

            $consulta->bindValue(":nombre", $_POST["nombre"]);
            $consulta->bindValue(":archivo", $archivo);
            $consulta->execute();

          }
        }

        // Cerramos la conexión
        $basededatos->close();

        echo "<p>Procesamiento finalizado</p>";
      }
    ?>

  </body>
</html>