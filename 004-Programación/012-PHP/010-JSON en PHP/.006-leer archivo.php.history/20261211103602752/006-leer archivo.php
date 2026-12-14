<?php
	$archivo = fopen("agenda.txt",'r');
  $contenido = fread($archivo,2048);
  echo $contenido;
  fclose($archivo);
?>	