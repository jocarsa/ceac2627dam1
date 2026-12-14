<?php

  // CLASE CLIENTE //////////////////////////////////////////

  class Cliente{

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
      $minif
    ){
      $this->nombre = $minombre;
      $this->apellidos = $misapellidos;
      $this->direccion = $midireccion;
      $this->codigopostal = $micodigopostal;
      $this->poblacion = $mipoblacion;
      $this->nif = $minif;
    }

    function nombreCompleto(){
      return $this->nombre." ".$this->apellidos;
    }

  }

  // CLASE PRODUCTO /////////////////////////////////////////

  class Producto{

    public $nombre;
    public $precio;
    public $cantidad;

    function __construct(
      $minombre,
      $miprecio,
      $micantidad
    ){
      $this->nombre = $minombre;
      $this->precio = $miprecio;
      $this->cantidad = $micantidad;
    }

    function calcularSubtotal(){
      return $this->precio * $this->cantidad;
    }

  }

  // CLASE FACTURA //////////////////////////////////////////

  class Factura{

    public $numero;
    public $fecha;
    public $cliente;
    public $productos;
    public $tipoiva;

    function __construct(
      $minumero,
      $mifecha,
      $micliente
    ){
      $this->numero = $minumero;
      $this->fecha = $mifecha;
      $this->cliente = $micliente;
      $this->productos = [];
      $this->tipoiva = 0.21;
    }

    function agregarProducto($producto){
      $this->productos[] = $producto;
    }

    function calcularBase(){

      $base = 0;

      foreach($this->productos as $producto){
        $base += $producto->calcularSubtotal();
      }

      return round($base,2);

    }

    function calcularIVA(){
      return round(
        $this->calcularBase() * $this->tipoiva,
        2
      );
    }

    function calcularTotal(){
      return $this->calcularBase() + $this->calcularIVA();
    }

  }

  // CREACIÓN DEL CLIENTE ///////////////////////////////////

  $cliente1 = new Cliente(
    "Jose Vicente",
    "Carratala Sanchis",
    "La calle de Jose Vicente",
    "46000",
    "Valencia",
    "12345678A"
  );

  // CREACIÓN DE LA FACTURA /////////////////////////////////

  $factura1 = new Factura(
    "2026-001",
    date("d/m/Y"),
    $cliente1
  );

  // AÑADIMOS PRODUCTOS A LA FACTURA /////////////////////////

  $factura1->agregarProducto(
    new Producto("Manzana",2,5)
  );

  $factura1->agregarProducto(
    new Producto("Pera",1,10)
  );

  $factura1->agregarProducto(
    new Producto("Fresa",3,4)
  );

  // FUNCIÓN PARA FORMATEAR IMPORTES /////////////////////////

  function moneda($cantidad){
    return number_format($cantidad,2,",",".")." €";
  }

?>

<!doctype html>
<html lang="es">
  <head>
    <meta charset="utf-8">
    <title>Factura <?php echo $factura1->numero; ?></title>

    <style>

      *{
        box-sizing:border-box;
      }

      body,html{
        margin:0;
        padding:0;
        background:#e5e7eb;
        font-family:Arial,sans-serif;
        color:#333;
        font-size:14px;
      }

      #pagina{
        background:white;
        padding:15mm;
        margin:30px auto;
        width:210mm;
        min-height:297mm;
        box-shadow:0 5px 25px rgba(0,0,0,0.15);
        display:flex;
        flex-direction:column;
      }

      header h1{
        font-size:36px;
        color:#1e3a5f;
        margin:0;
      }

      header section{
        display:flex;
        justify-content:space-between;
        gap:30px;
        margin:30px 0;
      }

      header article{
        width:50%;
      }

      header article h3{
        color:#1e3a5f;
        border-bottom:2px solid #1e3a5f;
        padding-bottom:10px;
      }

      header article p{
        margin:6px 0;
      }

      .datosfactura{
        display:flex;
        justify-content:space-between;
        background:#f1f5f9;
        padding:15px;
        margin-top:20px;
        border-radius:5px;
      }

      main{
        flex:1;
      }

      table{
        width:100%;
        border-collapse:collapse;
        margin-top:20px;
      }

      th{
        background:#1e3a5f;
        color:white;
        padding:12px;
        text-align:left;
      }

      td{
        padding:12px;
        border-bottom:1px solid #ddd;
      }

      tbody tr:nth-child(even){
        background:#f8fafc;
      }

      .numero{
        text-align:right;
      }

      #totales{
        width:50%;
        margin-left:auto;
        margin-top:30px;
      }

      #totales td{
        padding:12px;
      }

      #totalfinal{
        background:#1e3a5f;
        color:white;
        font-size:20px;
        font-weight:bold;
      }

      footer{
        border-top:1px solid #ccc;
        padding-top:20px;
        margin-top:50px;
        font-size:12px;
        color:#777;
      }

      button{
        display:block;
        margin:20px auto;
        background:#1e3a5f;
        color:white;
        padding:12px 25px;
        border:none;
        border-radius:5px;
        cursor:pointer;
      }

      @page{
        size:A4;
        margin:0;
      }

      @media print{

        body,html{
          background:white;
        }

        #pagina{
          margin:0;
          box-shadow:none;
          width:210mm;
          min-height:297mm;
        }

        button{
          display:none;
        }

      }

    </style>
  </head>

  <body>

    <button onclick="window.print()">
      Imprimir factura
    </button>

    <div id="pagina">

      <header>

        <h1>FACTURA</h1>

        <div class="datosfactura">

          <div>
            <strong>Número de factura:</strong>
            <?php echo $factura1->numero; ?>
          </div>

          <div>
            <strong>Fecha:</strong>
            <?php echo $factura1->fecha; ?>
          </div>

        </div>

        <section>

          <article>

            <h3>Emisor</h3>

            <p>Jose Vicente Carratala</p>
            <p>La calle de Jose Vicente</p>
            <p>46000 Valencia</p>
            <p>NIF: 87654321B</p>

          </article>

          <article>

            <h3>Receptor</h3>

            <p>
              <?php
                echo $factura1->cliente->nombreCompleto();
              ?>
            </p>

            <p>
              <?php
                echo $factura1->cliente->direccion;
              ?>
            </p>

            <p>
              <?php
                echo $factura1->cliente->codigopostal;
                echo " ";
                echo $factura1->cliente->poblacion;
              ?>
            </p>

            <p>
              NIF:
              <?php echo $factura1->cliente->nif; ?>
            </p>

          </article>

        </section>

      </header>

      <main>

        <table>

          <thead>
            <tr>
              <th>Concepto</th>
              <th class="numero">Cantidad</th>
              <th class="numero">Precio unitario</th>
              <th class="numero">Importe</th>
            </tr>
          </thead>

          <tbody>

            <?php

              foreach($factura1->productos as $producto){

                echo "<tr>";

                  echo "<td>";
                    echo $producto->nombre;
                  echo "</td>";

                  echo "<td class='numero'>";
                    echo $producto->cantidad;
                  echo "</td>";

                  echo "<td class='numero'>";
                    echo moneda($producto->precio);
                  echo "</td>";

                  echo "<td class='numero'>";
                    echo moneda($producto->calcularSubtotal());
                  echo "</td>";

                echo "</tr>";

              }

            ?>

          </tbody>

        </table>

        <table id="totales">

          <tr>
            <td>Base imponible</td>
            <td class="numero">
              <?php
                echo moneda($factura1->calcularBase());
              ?>
            </td>
          </tr>

          <tr>
            <td>
              IVA
              <?php echo $factura1->tipoiva * 100; ?>%
            </td>
            <td class="numero">
              <?php
                echo moneda($factura1->calcularIVA());
              ?>
            </td>
          </tr>

          <tr id="totalfinal">
            <td>TOTAL</td>
            <td class="numero">
              <?php
                echo moneda($factura1->calcularTotal());
              ?>
            </td>
          </tr>

        </table>

      </main>

      <footer>

        <p><strong>Forma de pago:</strong> Transferencia bancaria</p>
        <p>Gracias por confiar en nuestros servicios.</p>

      </footer>

    </div>

  </body>

</html>