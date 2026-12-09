<!doctype html>
<html>
  <head>
  	<style>
    	body,html{width:100%;height:100%;padding:0px;margin:0px;background:grey;}
      body{display:flex;align-items:center;justify-content:center;}
      main{width:600px;height:500px;background:white;padding:20px;}
      .semana{display:flex;justify-content:space-between;}
      .semana{font-family:monospace;text-align:right;height:100%;}
      section article{width:100%;height:100%;display:flex;flex-direction:column;justify-content:space-between;}
      section article div{font-size:10px;color:grey;}
      aside{color:white;font-family:8px;background:red;padding:5px;border-radius:5px;margin:5px;font-weight:bold;}
    </style>
  </head>
  <body>
  	<main>
      <?php
      // Nos conectamos a la base de datos///////////////////////
			$basededatos = new SQLite3('agenda.db');
      // Primero declaro los dias de la semana////////////////////
        $diasdelasemana = [
          'lunes',
          'martes',
          'miércoles',
          'jueves',
          'viernes',
          'sábado',
          'domingo'
        ];
        echo '<section class="semana" id="s1">';
        // Recorro los dias de la semana
        foreach($diasdelasemana as $dia){ // Cambiamos el for por el foreach
          echo '<article>'.$dia;
          for($hora = 0;$hora<=23;$hora++){
          	echo '<div>';
            echo $hora.":00";
            // Le pido a la base de datos si tiene un evento para ese dia y para esa hora
						$resultado = $basededatos->query("
            	SELECT * FROM eventos
              WHERE 
              diadelasemana = '".$dia."'
              AND
              horainicio = '".$hora."'
              ");
            // Si es cierto que tienes un evento, pintalo en la pantalla ////////////////
            while ($fila = $resultado->fetchArray(SQLITE3_ASSOC)) {
            	echo '<aside>'.$fila['nombre'].'</aside>';
            }
            echo '</div>';
          }
          echo '</article>';
        }
        echo '</section>';
        
        // Y cerramos la conexión///////////////////////////////////////////////////////
				$basededatos->close();
       ?> 
     </main>
  </body>
</html>