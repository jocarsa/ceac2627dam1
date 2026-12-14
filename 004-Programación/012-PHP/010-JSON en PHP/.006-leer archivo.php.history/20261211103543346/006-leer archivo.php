<?php
	$archivo = fopen("agenda.txt",'r');
  fwrite($archivo,"Hola desde PHP");
  fclose($archivo);
?>	