1:

mira tengo esta factura <?php
class Cliente {
    public $nombre;
    public $apellidos;
    public $direccion;
    public $codigopostal;
    public $poblacion;
    public $nif;

    function __construct(
        $minombre,
        $misapellidos,
        $midireccion,
        $micodigopostal,
        $mipoblacion,
        $minif = ""
    ) {
        $this->nombre = $minombre;
        $this->apellidos = $misapellidos;
        $this->direccion = $midireccion;
        $this->codigopostal = $micodigopostal;
        $this->poblacion = $mipoblacion;
        $this->nif = $minif;
    }

    public function getNombreCompleto() {
        return $this->nombre . " " . $this->apellidos;
    }
}

class Producto {
    public $nombre;
    public $precio; // Precio unitario
    public $cantidad;

    function __construct(
        $minombre,
        $miprecio,
        $micantidad = 1
    ) {
        $this->nombre = $minombre;
        $this->precio = $miprecio;
        $this->cantidad = $micantidad;
    }

    public function getSubtotal() {
        return $this->precio * $this->cantidad;
    }
}

class Factura {
    public $numero;
    public $fecha;
    public $emisor;   // Objeto Cliente
    public $cliente;  // Objeto Cliente
    public $productos = []; // Array de objetos Producto
    public $tipoIVA = 0.21; // 21%

    function __construct(
        $numero,
        Cliente $cliente,
        Cliente $emisor,
        $fecha = null
    ) {
        $this->numero = $numero;
        $this->cliente = $cliente;
        $this->emisor = $emisor;
        $this->fecha = $fecha ?? date("d/m/Y");
    }

    public function agregarProducto(Producto $producto) {
        $this->productos[] = $producto;
    }

    // Tu antigua función calcularTotales(), ahora como método de la factura
    public function calcularBaseImponible() {
        $base = 0;
        foreach ($this->productos as $producto) {
            $base += $producto->getSubtotal();
        }
        return $base;
    }

    public function calcularIVA() {
        return $this->calcularBaseImponible() * $this->tipoIVA;
    }

    public function calcularTotal() {
        return $this->calcularBaseImponible() + $this->calcularIVA();
    }

    public function calcularTotales() {
        // Mantiene el formato original: [iva, total]
        return [$this->calcularIVA(), $this->calcularTotal()];
    }
}

// ---------- Datos ----------

$emisor = new Cliente(
    "Jose Vicente",
    "Carratala Sanchis",
    "La calle de Jose Vicente",
    46000,
    "Valencia",
    "12345678A"
);

$cliente1 = new Cliente(
    "Jose Vicente",
    "Carratala Sanchis",
    "La calle de Jose Vicente",
    46000,
    "Valencia"
);

// Composición: la Factura CONTIENE un Cliente y un array de Productos
$factura = new Factura("2026-001", $cliente1, $emisor, "10/12/2026");

$factura->agregarProducto(new Producto("Manzana", 2, 10));
$factura->agregarProducto(new Producto("Pera", 1, 5));
$factura->agregarProducto(new Producto("Fresa", 3, 4));

function euros($cantidad) {
    return number_format($cantidad, 2, ",", ".") . " €";
}
?>

<!doctype html>
<html lang="es">
    <head>
        <meta charset="utf-8">
        <title>Factura <?php echo $factura->numero; ?></title>
        <style>
            body, html { background: grey; margin: 0; font-family: Arial, sans-serif; }
            #pagina { background: white; padding: 20px 30px; margin: auto; width: 210mm; min-height: 297mm; box-sizing: border-box; }
            #pagina header section { display: flex; justify-content: space-between; gap: 20px; }
            #pagina header article { flex: 1; }
            #pagina header article p { margin: 2px 0; }
            .datos-factura { margin: 20px 0; }
            table { width: 100%; border-collapse: collapse; margin-top: 20px; }
            th, td { border-bottom: 1px solid #ccc; padding: 8px; text-align: left; }
            th { background: #f0f0f0; }
            td.num, th.num { text-align: right; }
            #totales { width: 250px; margin-left: auto; margin-top: 20px; }
            #totales p { display: flex; justify-content: space-between; margin: 5px 0; }
            #totales p.total { font-weight: bold; font-size: 1.2em; border-top: 2px solid #000; padding-top: 8px; }
            footer { margin-top: 40px; font-size: 0.9em; color: #555; }
        </style>
    </head>
    <body>
        <div id="pagina">
            <header>
                <h1>Factura <?php echo $factura->numero; ?></h1>
                <p class="datos-factura">Fecha: <?php echo $factura->fecha; ?></p>
                <section>
                    <article>
                        <h3>Emisor</h3>
                        <p><?php echo $factura->emisor->getNombreCompleto(); ?></p>
                        <p><?php echo $factura->emisor->direccion; ?></p>
                        <p><?php echo $factura->emisor->codigopostal . " " . $factura->emisor->poblacion; ?></p>
                        <p><?php echo $factura->emisor->nif; ?></p>
                    </article>
                    <article>
                        <h3>Receptor</h3>
                        <p><?php echo $factura->cliente->getNombreCompleto(); ?></p>
                        <p><?php echo $factura->cliente->direccion; ?></p>
                        <p><?php echo $factura->cliente->codigopostal . " " . $factura->cliente->poblacion; ?></p>
                    </article>
                </section>
            </header>

            <main>
                <table>
                    <thead>
                        <tr>
                            <th>Producto</th>
                            <th class="num">Cantidad</th>
                            <th class="num">Precio unitario</th>
                            <th class="num">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($factura->productos as $producto): ?>
                        <tr>
                            <td><?php echo $producto->nombre; ?></td>
                            <td class="num"><?php echo $producto->cantidad; ?></td>
                            <td class="num"><?php echo euros($producto->precio); ?></td>
                            <td class="num"><?php echo euros($producto->getSubtotal()); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>

                <div id="totales">
                    <p><span>Base imponible:</span> <span><?php echo euros($factura->calcularBaseImponible()); ?></span></p>
                    <p><span>IVA (21%):</span> <span><?php echo euros($factura->calcularIVA()); ?></span></p>
                    <p class="total"><span>Total:</span> <span><?php echo euros($factura->calcularTotal()); ?></span></p>
                </div>
            </main>

            <footer>
                <p>Gracias por su compra.</p>
            </footer>
        </div>
    </body>
</html>
 pero lo que quiero es poder editar los datos y guardarlo en json <?php
	$agenda = [
    "nombre"=>"Jose Vicente",
    "apellidos"=>"Carratala Sanchis",
    "email"=>"info@jocarsa.com"
  ];
  
  echo json_encode($agenda);
?>	 al disco duro <?php
	$archivo = fopen("agenda.txt",'w');
  fwrite($archivo,"Hola desde PHP");
  fclose($archivo);
?>

