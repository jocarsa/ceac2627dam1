<?php
	class Cliente{
  	public $nombre;
    public $apellidos;
    public $direccion;
    public $codigopostal;
    public $poblacion;
    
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
  }
  
  class Producto{
  	public $nombre;
    public $precio;
    function __construct(
    	$minombre,
      $miprecio
      ){	
        $this->nombre = $minombre;
        $this->precio = $miprecio;
    }
  }
  
  $cliente1 = new Cliente(
  	"Jose Vicente",
    "Carratala Sanchis",
    "La calle de Jose Vicente",
    46000,
    "Valencia");
  $frutas = [];
  $frutas[] = new Producto("Manzana",2);
  $frutas[] = new Producto("Pera",1);
  $frutas[] = new Producto("Fresa",3);
  
?>

<!doctype html>
<html>
	<head>
  	<style>
    	body,html{background:grey;}
      #pagina{background:white;padding:20px;margin:auto;width:210mm;height:297mm;}
      #pagina header section{display:flex;justify-content:space-between;}
    </style>
  </head>
  <body>
  	<div id="pagina">
    	<header>
      	<h1>Factura</h1>
        <section>
          <article>
            <h3>Emisor</h3>
            <p>Jose Vicente Carratala</p>
            <p>La calle de JOse Vicente</p>
            <p>46000 Valencia</p>
            <p>12345678A</p>
          </article>
          <article>
            <h3>Receptor</h3>
            <p><?php echo $cliente1->nombre." ".$cliente1->apellidos ?></p>
            <p><?php echo $cliente1->direccion; ?></p>
            <p><?php echo $cliente1->codigopostal; ?></p>
            <p><?php echo $cliente1->poblacion; ?></p>
          </article>
        </section>
      </header>
      <main>
      	<?php
        	foreach($frutas as $fruta){	// Recorro cad una de las frutas
          	echo $fruta->nombre;			// Pongo su nombre
            echo $fruta->precio;			// Pongo su precio
            echo "<hr>";
          }
        ?>
      </main>
      <footer>
      </footer>
    </div>
  </body>
</html>