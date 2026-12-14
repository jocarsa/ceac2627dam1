<?php
	function calcularTotales($base){
  	$iva = $base*0.21;
    $total = $base + $iva;
    return [$iva,$total];
  }
  
  $totales = calcularTotales(1000);
  
  echo $totales->iva;
  echo "<br>";
  echo $totales->total;
?>