<!doctype html>
<html>
  <head>
  	<style>
    	
    </style>
  </head>
  <body>
  	<main>
      <?php
        echo '<section class="semana" id="s1">';
        for($dia = 1;$dia<=7;$dia++){
        echo '<article>'.$dia;
        for($hora = 0;$hora<=23;$hora++){
        echo '<div>'.$hora.':00</div>';
        }
        echo '</article>';
        }
        echo '</section>';
       ?> 
     </main>
  </body>
</html>