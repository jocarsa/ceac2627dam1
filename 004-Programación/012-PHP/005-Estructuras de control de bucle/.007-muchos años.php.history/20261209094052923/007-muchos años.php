<!doctype html>
<html>
  <head>
  </head>
  <body>
  	<?php
      for($anio = 2000;$anio<2100;$anio++){
      	echo $anio;
        for($semana = 1;$semana < 52;$semana++){
          echo '<section class="semana" id="s1">';
            for($dia = 1;$dia<=7;$dia++){
              echo '<article>'.$dia;
              for($hora = 0;$hora<=23;$hora++){
                echo '<div>'.$hora.':00</div>';
              }
              echo '</article>';
            }
             echo '</section>';
          }
       }
     ?> 
  </body>
</html>