<?php
	function calcularTotales($base){
  	$iva = $base*0.21;
    $total = $base + $iva;
    return {"iva":$iva,"total":$total}
  }
  
  $totales = calcularTotales(1000);
  
  echo $totales->iva;
?>