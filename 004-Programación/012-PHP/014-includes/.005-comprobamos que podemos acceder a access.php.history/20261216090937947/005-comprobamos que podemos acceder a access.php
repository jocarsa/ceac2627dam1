<?php
	$archivo = "/var/log/apache2/access.log"; // C:\xampp\logs\access.log
  $lector = fopen($archivo,'r');
  while($linea = readlines($lector,2048)){
  	echo $linea;
  }
  fclose($archivo);
?>