<!doctype html>
<html>
  <head>
  </head>
  <body>
    <section class="semana" id="s1">
    	<?php
        for($dia = 1;$dia<=7;$dia++){
      		echo '<article>'.$dia;
        	for($hora = 0;$hora<=23;$hora++){
          	echo '<div>'.$hora.':00</div>';
          }
        	echo '</article>';
        }
      ?>
     </section>
  </body>
</html>