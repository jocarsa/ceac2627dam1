<?php
	$archivo = fopen("agenda.txt",'w');
  fwrite($archivo,"Hola desde PHP");
  fclose($archivo);
?>	