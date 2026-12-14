<?php
	class Cliente{
  	public $nombre;
    public $apellidos;
    public $direccion;
    public $codigopostal;
    pbulic $poblacion;
    
    function __construct(
    	$minombre,
      $misapellidos,
      $midireccion,
      $micodigopostal,
      $mipoblacion
      ){	// Como el __init__ en Python
        $this->nombre = $minombre;
        $this->apellidos = $misapellidos;
        $this->direccion = $midireccion;
        $this->codigopostal = $micodigopostal;
        $this->poblacion = $mipoblacion;
    }
    
    function dimeNombre(){
    	return $this->nombre." ".$this->apellidos;
    }
  }
  
  $cliente1 = new Cliente(
  	"Jose Vicente",
    "Carratala Sanchis",
    "La calle de Jose Vicente",
    46000,
    "Valencia");
  
  echo $cliente1->dimeNombre();
?>