<?php
	function calcularTotales($base){
  	$iva = $base*0.21;
    $total = $base + $iva;
    return [$iva,$total];
  }
  
  $totales = calcularTotales(1000);
  echo "1000";
  echo "<br>";
  echo $totales[0];
  echo "<br>";
  echo $totales[1];
?>