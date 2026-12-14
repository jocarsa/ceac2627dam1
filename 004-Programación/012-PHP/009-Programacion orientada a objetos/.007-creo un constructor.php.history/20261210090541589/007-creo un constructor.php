<?php
	class Cliente{
  	public $nombre;
    public $apellidos;
    
    function __construct($minombre,$misapellidos){	// Como el __init__ en Python
    	$this->nombre = $minombre;
    	$this->apellidos = $misapellidos;
    }
    
    function dimeNombre(){
    	return $this->nombre." ".$this->apellidos;
    }
  }
  
  $cliente1 = new Cliente();
  $cliente1->nombre = "Jose Vicente";
  $cliente1->apellidos = "Carratala Sanchis";
  
  echo $cliente1->dimeNombre();
?>