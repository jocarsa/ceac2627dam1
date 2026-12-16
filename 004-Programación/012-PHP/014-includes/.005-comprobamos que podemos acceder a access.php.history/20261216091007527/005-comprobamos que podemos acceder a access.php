<?php
  $archivo = "/var/log/apache2/access.log"; // C:\xampp\apache\logs\access.log
  $lector = fopen($archivo, 'r');

  while($linea = fgets($lector, 2048)){
    echo $linea."<br>";
  }

  fclose($lector);
?>