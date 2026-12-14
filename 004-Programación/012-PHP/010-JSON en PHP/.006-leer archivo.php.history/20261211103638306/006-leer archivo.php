<?php
	$archivo = fopen("agenda.txt",'r');	// Abrimos un archivo en modo lectura
  $contenido = fread($archivo,2048);	// Leemos los primeros 2048 bytes
  echo $contenido;										// Lo sacamos por pantalla
  fclose($archivo);										// Cerramos el archivo
?>	