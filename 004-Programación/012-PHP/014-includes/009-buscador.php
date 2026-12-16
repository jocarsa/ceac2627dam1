
<!doctype html>
<html>
  <head>
    <meta charset="utf-8">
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
      thead input{
        width: 100%;
        box-sizing: border-box;
        padding: 5px;
        border: 1px solid lightgrey;
        border-radius: 3px;
        font-size: 11px;
      }
      thead tr:nth-child(2) th{
        background: #333;
        padding: 5px;
      }
      thead{
        position: sticky;
        top: 0;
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
        <tr>
          <th><input type="text" placeholder="IP"></th>
          <th><input type="text" placeholder="Año"></th>
          <th><input type="text" placeholder="Mes"></th>
          <th><input type="text" placeholder="Día"></th>
          <th><input type="text" placeholder="Hora"></th>
          <th><input type="text" placeholder="Minuto"></th>
          <th><input type="text" placeholder="Segundo"></th>
          <th><input type="text" placeholder="GMT"></th>
          <th><input type="text" placeholder="Método"></th>
          <th><input type="text" placeholder="Recurso"></th>
          <th><input type="text" placeholder="Protocolo"></th>
          <th><input type="text" placeholder="Estado"></th>
          <th><input type="text" placeholder="Bytes"></th>
          <th><input type="text" placeholder="Referente"></th>
          <th><input type="text" placeholder="Navegador"></th>
        </tr>
      </thead>
      <tbody>
        <?php
          // Abrimos el archivo
          $archivo = fopen("access.log", "r");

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
    <script>

      // Seleccionamos todos los buscadores
      let buscadores = document.querySelectorAll("thead input");

      // Seleccionamos todas las filas de datos
      let filas = document.querySelectorAll("tbody tr");

      // Recorremos todos los buscadores
      buscadores.forEach(function(buscador){

        // Escuchamos cuando el usuario escribe
        buscador.oninput = function(){

          // Recorremos todas las filas
          filas.forEach(function(fila){

            // Inicialmente consideramos que la fila coincide
            let coincide = true;

            // Recorremos todos los buscadores
            buscadores.forEach(function(input, indice){

              // Obtenemos el texto del buscador
              let busqueda = input.value.toLowerCase().trim();

              // Obtenemos el texto de la celda correspondiente
              let contenido = fila.cells[indice].textContent.toLowerCase();

              // Comprobamos si la celda contiene la búsqueda
              if(!contenido.includes(busqueda)){
                coincide = false;
              }

            });

            // Mostramos u ocultamos la fila
            if(coincide){
              fila.style.display = "";
            }else{
              fila.style.display = "none";
            }

          });

        };

      });

    </script>
  </body>
</html>
