<?php
	$archivo = fopen("agenda.txt",'r');
  $contenido = fread($archivo,2048);
  fclose($archivo);
?>	