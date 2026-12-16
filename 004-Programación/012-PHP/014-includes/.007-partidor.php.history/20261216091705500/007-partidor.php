<!doctype html>
<html>
  <head>
    <style>
      table{
        border-collapse: collapse;
        width: 100%;
        font-family: sans-serif;
        font-size: 12px;
      }
      td, th{
        border: 1px solid lightgrey;
        padding: 10px;
      }
      th{
        background: black;
        color: white;
      }
      tr:nth-child(even){
        background: #f0f0f0;
      }
    </style>
  </head>
  <body>
    <table>
      <thead>
        <tr>
          <th>IP</th>
          <th>Fecha</th>
          <th>Método</th>
          <th>Recurso</th>
          <th>Protocolo</th>
          <th>Estado</th>
          <th>Bytes</th>
          <th>Referente</th>
          <th>Navegador</th>
        </tr>
      </thead>
      <tbody>
        <?php
          // Abrimos el archivo
          $archivo = fopen("/var/log/apache2/access.log", "r");

          // Si hemos podido abrir el archivo
          if($archivo){

            // Leemos línea por línea
            while(($linea = fgets($archivo)) !== false){

              // Separamos los bloques entre comillas
              $bloques = explode('"', $linea);

              // Comprobamos que la línea tiene el formato esperado
              if(count($bloques) < 7){
                continue;
              }

              // Separamos la cabecera
              $cabecera = explode(" ", trim($bloques[0]), 4);

              // Separamos la petición HTTP
              $peticion = explode(" ", $bloques[1], 3);

              // Separamos el estado y los bytes
              $respuesta = explode(" ", trim($bloques[2]));

              // Creamos un array con todos los datos
              $datos = [
                $cabecera[0],
                trim($cabecera[3], "[]"),
                $peticion[0],
                urldecode($peticion[1] ?? ""),
                $peticion[2] ?? "",
                $respuesta[0],
                $respuesta[1] ?? "",
                $bloques[3],
                $bloques[5]
              ];

              // Pintamos una fila de la tabla
              echo "<tr>";

              foreach($datos as $dato){
                echo "<td>".htmlspecialchars($dato)."</td>";
              }

              echo "</tr>";
            }

            // Cerramos el archivo
            fclose($archivo);
          }
        ?>
      </tbody>
    </table>
  </body>
</html>