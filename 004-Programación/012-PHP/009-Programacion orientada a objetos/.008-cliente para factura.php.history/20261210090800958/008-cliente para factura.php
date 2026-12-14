<?php
	class Cliente{
  	public $nombre;
    public $apellidos;
    public $direccion;
    public $codigopostal;
    pbulic $poblacion;
    
    function __construct($minombre,$misapellidos){	// Como el __init__ en Python
    	$this->nombre = $minombre;
    	$this->apellidos = $misapellidos;
    }
    
    function dimeNombre(){
    	return $this->nombre." ".$this->apellidos;
    }
  }
  
  $cliente1 = new Cliente("Jose Vicente","Carratala Sanchis");
  
  echo $cliente1->dimeNombre();
?>