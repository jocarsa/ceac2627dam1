<?php
	class Cliente{
  	public $nombre;
    public $apellidos;
    
    function dimeNombre(){
    	return $nombre." ".$apellidos;
    }
  }
  
  $cliente1 = new Cliente();
  $cliente1->nombre = "Jose Vicente";
  $cliente1->apellidos = "Carratala Sanchis";
  
  echo $cliente1->dimeNombre();
?>