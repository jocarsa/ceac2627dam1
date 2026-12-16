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
          <th>Año</th>
          <th>Mes</th>
          <th>Día</th>
          <th>Hora</th>
          <th>Minuto</th>
          <th>Segundo</th>
          <th>GMT</th>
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

          if($archivo){

            // Leemos línea por línea
            while(($linea = fgets($archivo)) !== false){

              // Separamos los bloques entre comillas
              $bloques = explode('"', $linea);

              if(count($bloques) < 7){
                continue;
              }

              // Separamos la cabecera
              $cabecera = explode(" ", trim($bloques[0]), 4);

              // Extraemos la fecha
              $fecha = trim($cabecera[3], "[]");

              // Separamos la fecha de la zona horaria
              $fecha_gmt = explode(" ", $fecha);

              // Separamos día, mes y año
              $fecha_partida = explode("/", $fecha_gmt[0]);

              // Separamos año, hora, minuto y segundo
              $tiempo = explode(":", $fecha_partida[2]);

              // Obtenemos los siete componentes
              $anio = $tiempo[0];
              $mes = date("m", strtotime($fecha_partida[1]." 1 2000"));
              $dia = $fecha_partida[0];
              $hora = $tiempo[1];
              $minuto = $tiempo[2];
              $segundo = $tiempo[3];
              $gmt = $fecha_gmt[1];

              // Separamos la petición HTTP
              $peticion = explode(" ", $bloques[1], 3);

              // Separamos el estado y los bytes
              $respuesta = explode(" ", trim($bloques[2]));

              // Creamos un array con todos los datos
              $datos = [
                $cabecera[0],
                $anio,
                $mes,
                $dia,
                $hora,
                $minuto,
                $segundo,
                $gmt,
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