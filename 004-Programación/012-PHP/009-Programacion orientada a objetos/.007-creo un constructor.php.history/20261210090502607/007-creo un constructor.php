<?php
	class Cliente{
  	public $nombre;
    public $apellidos;
    
    function __construct(){	// Como el __init__ en Python
    	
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