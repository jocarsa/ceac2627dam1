<!doctype html>
<html>
  <head>
    <meta charset="utf-8">
    <style>
      html,body{
        width:100%;
        height:100%;
        padding:0px;
        margin:0px;
        background:#e9edf2;
        font-family:Arial,sans-serif;
      }
      body{
        display:flex;
        align-items:center;
        justify-content:center;
      }
      main{
        width:95%;
        max-width:1400px;
        height:90vh;
        background:white;
        padding:20px;
        box-sizing:border-box;
        border-radius:15px;
        box-shadow:0px 10px 40px rgba(0,0,0,0.1);
      }
      .semana{
        display:flex;
        justify-content:space-between;
        height:100%;
        gap:5px;
      }
      section article{
        width:100%;
        min-width:0px;
        height:100%;
        display:flex;
        flex-direction:column;
        text-align:center;
        text-transform:capitalize;
        font-weight:bold;
        font-size:14px;
        color:#344054;
        gap:0px;
      }
      section article div{
        position:relative;
        flex:1;
        min-height:0px;
        font-size:9px;
        font-weight:normal;
        color:#98a2b3;
        text-align:left;
        padding-left:4px;
        box-sizing:border-box;
        border-top:1px solid #e9edf2;
        background:#fafbfc;
      }
      section article div:first-of-type{
        margin-top:15px;
      }
      section article:nth-child(6) div,
      section article:nth-child(7) div{
        background:#f0f3f8;
      }
      aside{
        position:absolute;
        top:0px;
        left:30px;
        right:3px;
        z-index:1;
        color:white;
        font-family:Arial,sans-serif;
        font-size:11px;
        padding:3px 6px;
        border-radius:5px;
        font-weight:bold;
        box-sizing:border-box;
        text-align:left;
        text-transform:none;
        display:flex;
        align-items:center;
        overflow:hidden;
        box-shadow:0px 2px 4px rgba(0,0,0,0.1);
        transition:filter 0.2s;
        cursor:pointer;
      }
      aside:hover{
        filter:brightness(1.1);
        z-index:2;
      }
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
        foreach($diasdelasemana as $dia){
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

              // Calculo la duración del evento
              $duracion = $fila['horafinal'] - $fila['horainicio'];

              // Pinto el evento con su duración y su color
              echo '<aside style="
                background:'.$fila['color'].';
                height:calc('.($duracion*100).'% - 2px);
              ">'.$fila['nombre'].'</aside>';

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