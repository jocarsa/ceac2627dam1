<?php

// ==================================================
// 1. DEFINICIÓN DE CLASES
// ==================================================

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
    public $precio;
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
    public $emisor;
    public $cliente;
    public $productos = [];
    public $tipoIVA = 0.21;

    function __construct(
        $numero,
        Cliente $cliente,
        Cliente $emisor,
        $fecha = null
    ) {
        $this->numero = $numero;
        $this->cliente = $cliente;
        $this->emisor = $emisor;
        $this->fecha = $fecha ?? date("Y-m-d");
    }

    public function agregarProducto(Producto $producto) {
        $this->productos[] = $producto;
    }

    public function calcularBaseImponible() {
        $base = 0;

        foreach ($this->productos as $producto) {
            $base += $producto->getSubtotal();
        }

        return round($base, 2);
    }

    public function calcularIVA() {
        return round(
            $this->calcularBaseImponible() * $this->tipoIVA,
            2
        );
    }

    public function calcularTotal() {
        return $this->calcularBaseImponible()
             + $this->calcularIVA();
    }

    public function calcularTotales() {
        return [
            $this->calcularIVA(),
            $this->calcularTotal()
        ];
    }
}

// ==================================================
// 2. FUNCIONES AUXILIARES
// ==================================================

function euros($cantidad) {
    return number_format($cantidad, 2, ",", ".") . " €";
}

function escapar($texto) {
    return htmlspecialchars(
        (string)$texto,
        ENT_QUOTES,
        "UTF-8"
    );
}

// Convertimos un array en un objeto Cliente

function crearCliente($datos) {
    return new Cliente(
        $datos["nombre"],
        $datos["apellidos"],
        $datos["direccion"],
        $datos["codigopostal"],
        $datos["poblacion"],
        $datos["nif"]
    );
}

// Convertimos un array en un objeto Factura

function crearFactura($datos) {

    $emisor = crearCliente($datos["emisor"]);
    $cliente = crearCliente($datos["cliente"]);

    $factura = new Factura(
        $datos["numero"],
        $cliente,
        $emisor,
        $datos["fecha"]
    );

    $factura->tipoIVA = (float)$datos["tipoIVA"];

    foreach ($datos["productos"] as $producto) {

        $factura->agregarProducto(
            new Producto(
                $producto["nombre"],
                (float)$producto["precio"],
                (int)$producto["cantidad"]
            )
        );
    }

    return $factura;
}

// ==================================================
// 3. ARCHIVO DE PERSISTENCIA
// ==================================================

$ruta = __DIR__ . "/factura.json";
$mensaje = "";

// ==================================================
// 4. GUARDAMOS LOS DATOS DEL FORMULARIO
// ==================================================

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Recuperamos los datos enviados por HTML

    $datos = $_POST;

    // Eliminamos productos sin nombre

    $datos["productos"] = array_values(
        array_filter(
            $datos["productos"] ?? [],
            function($producto) {
                return trim($producto["nombre"]) != "";
            }
        )
    );

    // Reconstruimos el objeto factura

    $factura = crearFactura($datos);

    // Convertimos el objeto en JSON

    $json = json_encode(
        $factura,
        JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE
    );

    // Abrimos el archivo para escritura

    $archivo = $json !== false
        ? fopen($ruta, "w")
        : false;

    if ($archivo !== false) {

        // Escribimos el JSON en el disco duro

        $escritos = fwrite($archivo, $json);

        // Cerramos el archivo

        fclose($archivo);

        if ($escritos === strlen($json)) {
            $mensaje = "Factura guardada correctamente";
        } else {
            $mensaje = "Error al escribir la factura";
        }

    } else {
        $mensaje = "No se ha podido guardar la factura";
    }

// ==================================================
// 5. RECUPERAMOS LOS DATOS DEL DISCO DURO
// ==================================================

} elseif (file_exists($ruta)) {

    // Abrimos el archivo en modo lectura

    $archivo = fopen($ruta, "r");

    // Leemos el contenido

    $json = stream_get_contents($archivo);

    // Cerramos el archivo

    fclose($archivo);

    // Convertimos el JSON en un array asociativo

    $datos = json_decode($json, true);

    // Reconstruimos el objeto factura

    $factura = crearFactura($datos);

// ==================================================
// 6. CREAMOS UNA FACTURA POR DEFECTO
// ==================================================

} else {

    $emisor = new Cliente(
        "Jose Vicente",
        "Carratala Sanchis",
        "La calle de Jose Vicente",
        "46000",
        "Valencia",
        "12345678A"
    );

    $cliente = new Cliente(
        "Jose Vicente",
        "Carratala Sanchis",
        "La calle de Jose Vicente",
        "46000",
        "Valencia",
        ""
    );

    $factura = new Factura(
        "2026-001",
        $cliente,
        $emisor,
        "2026-12-10"
    );

    $factura->agregarProducto(
        new Producto("Manzana", 2, 10)
    );

    $factura->agregarProducto(
        new Producto("Pera", 1, 5)
    );

    $factura->agregarProducto(
        new Producto("Fresa", 3, 4)
    );
}

?>

<!doctype html>
<html lang="es">
    <head>
        <meta charset="utf-8">
        <meta name="viewport"
              content="width=device-width, initial-scale=1">

        <title>Factura editable</title>

        <style>

            * {
                box-sizing: border-box;
            }

            html, body {
                background: #e2e8f0;
                margin: 0;
                font-family: Arial, sans-serif;
                color: #334155;
                font-size: 13px;
            }

            #pagina {
                background: white;
                padding: 40px;
                margin: 30px auto;
                width: 210mm;
                max-width: 98%;
                min-height: 297mm;
                box-shadow: 0 10px 40px #0002;
            }

            h1 {
                font-size: 32px;
                margin: 0 0 20px;
                color: #0f172a;
            }

            h3 {
                color: #64748b;
                text-transform: uppercase;
                font-size: 12px;
                letter-spacing: 1px;
            }

            header section {
                display: flex;
                gap: 30px;
                margin: 30px 0;
            }

            header article {
                flex: 1;
                min-width: 0;
            }

            label {
                display: block;
                font-size: 11px;
                color: #64748b;
                margin-top: 8px;
            }

            input, select {
                width: 100%;
                padding: 8px;
                border: 1px solid #e2e8f0;
                border-radius: 4px;
                font: inherit;
                color: inherit;
                outline: none;
                background: #f8fafc;
            }

            input:focus, select:focus {
                border-color: #2563eb;
                background: white;
            }

            .datos-factura {
                display: flex;
                gap: 20px;
            }

            .datos-factura div {
                flex: 1;
            }

            table {
                width: 100%;
                border-collapse: collapse;
                margin-top: 20px;
            }

            th, td {
                border-bottom: 1px solid #e2e8f0;
                padding: 8px 5px;
                text-align: left;
            }

            th {
                background: #f1f5f9;
                font-size: 11px;
            }

            td input[type="number"] {
                text-align: right;
            }

            td.num, th.num {
                text-align: right;
                white-space: nowrap;
            }

            .cantidad {
                width: 80px;
            }

            .precio {
                width: 110px;
            }

            #totales {
                width: 280px;
                margin-left: auto;
                margin-top: 30px;
            }

            #totales p {
                display: flex;
                justify-content: space-between;
                align-items: center;
                margin: 10px 0;
            }

            #totales select {
                width: 80px;
            }

            #totales .total {
                font-weight: bold;
                font-size: 20px;
                border-top: 2px solid #334155;
                padding-top: 12px;
            }

            button {
                border: none;
                padding: 10px 16px;
                border-radius: 5px;
                background: #2563eb;
                color: white;
                cursor: pointer;
                font: inherit;
            }

            button:hover {
                opacity: 0.85;
            }

            .eliminar {
                background: #fee2e2;
                color: #dc2626;
                padding: 7px 10px;
            }

            .secundario {
                background: #e2e8f0;
                color: #334155;
            }

            .acciones {
                display: flex;
                justify-content: space-between;
                gap: 10px;
                margin-top: 30px;
            }

            .mensaje {
                background: #dcfce7;
                color: #166534;
                padding: 12px;
                border-radius: 5px;
                margin-bottom: 20px;
            }

            footer {
                margin-top: 50px;
                color: #64748b;
                font-size: 12px;
            }

            @page {
                size: A4;
                margin: 12mm;
            }

            @media print {

                html, body {
                    background: white;
                }

                #pagina {
                    margin: 0;
                    padding: 0;
                    width: 100%;
                    min-height: 0;
                    box-shadow: none;
                }

                input, select {
                    background: transparent;
                    border: none;
                    padding: 3px;
                    appearance: none;
                }

                button, .mensaje, .no-imprimir {
                    display: none;
                }
            }

        </style>
    </head>

    <body>

        <div id="pagina">

            <?php if ($mensaje != ""): ?>
                <div class="mensaje">
                    <?php echo escapar($mensaje); ?>
                </div>
            <?php endif; ?>

            <form method="POST">

                <header>

                    <h1>Factura</h1>

                    <div class="datos-factura">

                        <div>
                            <label>Número de factura</label>
                            <input
                                type="text"
                                name="numero"
                                required
                                value="<?php echo escapar($factura->numero); ?>"
                            >
                        </div>

                        <div>
                            <label>Fecha</label>
                            <input
                                type="date"
                                name="fecha"
                                required
                                value="<?php echo escapar($factura->fecha); ?>"
                            >
                        </div>

                    </div>

                    <section>

                        <?php

                        $personas = [
                            "emisor" => $factura->emisor,
                            "cliente" => $factura->cliente
                        ];

                        $campos = [
                            "nombre" => "Nombre",
                            "apellidos" => "Apellidos",
                            "direccion" => "Dirección",
                            "codigopostal" => "Código postal",
                            "poblacion" => "Población",
                            "nif" => "NIF"
                        ];

                        foreach ($personas as $tipo => $persona):

                        ?>

                            <article>

                                <h3>
                                    <?php echo escapar($tipo); ?>
                                </h3>

                                <?php foreach ($campos as $campo => $titulo): ?>

                                    <label>
                                        <?php echo escapar($titulo); ?>
                                    </label>

                                    <input
                                        type="text"
                                        name="<?php echo $tipo; ?>[<?php echo $campo; ?>]"
                                        value="<?php echo escapar($persona->$campo); ?>"
                                    >

                                <?php endforeach; ?>

                            </article>

                        <?php endforeach; ?>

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
                                <th class="no-imprimir"></th>
                            </tr>
                        </thead>

                        <tbody id="productos">

                            <?php foreach ($factura->productos as $i => $producto): ?>

                                <tr>

                                    <td>
                                        <input
                                            type="text"
                                            name="productos[<?php echo $i; ?>][nombre]"
                                            value="<?php echo escapar($producto->nombre); ?>"
                                        >
                                    </td>

                                    <td>
                                        <input
                                            type="number"
                                            class="cantidad"
                                            name="productos[<?php echo $i; ?>][cantidad]"
                                            value="<?php echo $producto->cantidad; ?>"
                                            min="1"
                                            step="1"
                                            required
                                        >
                                    </td>

                                    <td>
                                        <input
                                            type="number"
                                            class="precio"
                                            name="productos[<?php echo $i; ?>][precio]"
                                            value="<?php echo $producto->precio; ?>"
                                            min="0"
                                            step="0.01"
                                            required
                                        >
                                    </td>

                                    <td class="num subtotal">
                                        <?php echo euros($producto->getSubtotal()); ?>
                                    </td>

                                    <td class="no-imprimir">
                                        <button
                                            type="button"
                                            class="eliminar"
                                            onclick="eliminarProducto(this)"
                                        >×</button>
                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        </tbody>

                    </table>

                    <br>

                    <button
                        type="button"
                        class="secundario"
                        onclick="agregarProducto()"
                    >
                        + Añadir producto
                    </button>

                    <div id="totales">

                        <p>
                            <span>Base imponible:</span>
                            <span id="base">
                                <?php echo euros($factura->calcularBaseImponible()); ?>
                            </span>
                        </p>

                        <p>
                            <span>Tipo de IVA:</span>

                            <select name="tipoIVA" id="tipoIVA">

                                <?php foreach ([0.21, 0.10, 0.04, 0] as $tipo): ?>

                                    <option
                                        value="<?php echo $tipo; ?>"
                                        <?php if ($factura->tipoIVA == $tipo) echo "selected"; ?>
                                    >
                                        <?php echo $tipo * 100; ?>%
                                    </option>

                                <?php endforeach; ?>

                            </select>
                        </p>

                        <p>
                            <span>IVA:</span>
                            <span id="iva">
                                <?php echo euros($factura->calcularIVA()); ?>
                            </span>
                        </p>

                        <p class="total">
                            <span>Total:</span>
                            <span id="total">
                                <?php echo euros($factura->calcularTotal()); ?>
                            </span>
                        </p>

                    </div>

                </main>

                <div class="acciones">

                    <button
                        type="button"
                        class="secundario"
                        onclick="window.print()"
                    >
                        Imprimir factura
                    </button>

                    <button type="submit">
                        Guardar factura
                    </button>

                </div>

                <footer>
                    <p>Gracias por su compra.</p>
                </footer>

            </form>

        </div>

        <script>

            // Índice para identificar los nuevos productos

            let indice = <?php echo count($factura->productos); ?>;

            // Formatear cantidades monetarias

            function euros(cantidad) {

                return cantidad.toLocaleString("es-ES", {
                    style: "currency",
                    currency: "EUR"
                });

            }

            // Recalcular los importes de la factura

            function calcularTotales() {

                let base = 0;

                let filas = document.querySelectorAll(
                    "#productos tr"
                );

                filas.forEach(function(fila) {

                    let cantidad = Number(
                        fila.querySelector(".cantidad").value
                    );

                    let precio = Number(
                        fila.querySelector(".precio").value
                    );

                    let subtotal = cantidad * precio;

                    fila.querySelector(".subtotal").textContent =
                        euros(subtotal);

                    base += subtotal;

                });

                base = Math.round(base * 100) / 100;

                let tipoIVA = Number(
                    document.querySelector("#tipoIVA").value
                );

                let iva = Math.round(base * tipoIVA * 100) / 100;

                let total = base + iva;

                document.querySelector("#base").textContent =
                    euros(base);

                document.querySelector("#iva").textContent =
                    euros(iva);

                document.querySelector("#total").textContent =
                    euros(total);

            }

            // Añadir un nuevo producto

            function agregarProducto() {

                let fila = document.createElement("tr");

                fila.innerHTML = `
                    <td>
                        <input
                            type="text"
                            name="productos[${indice}][nombre]"
                            placeholder="Nuevo producto"
                        >
                    </td>

                    <td>
                        <input
                            type="number"
                            class="cantidad"
                            name="productos[${indice}][cantidad]"
                            value="1"
                            min="1"
                            step="1"
                            required
                        >
                    </td>

                    <td>
                        <input
                            type="number"
                            class="precio"
                            name="productos[${indice}][precio]"
                            value="0"
                            min="0"
                            step="0.01"
                            required
                        >
                    </td>

                    <td class="num subtotal">
                        0,00 €
                    </td>

                    <td class="no-imprimir">
                        <button
                            type="button"
                            class="eliminar"
                            onclick="eliminarProducto(this)"
                        >×</button>
                    </td>
                `;

                document.querySelector("#productos")
                    .appendChild(fila);

                indice++;

                calcularTotales();

            }

            // Eliminar un producto

            function eliminarProducto(boton) {

                boton.closest("tr").remove();

                calcularTotales();

            }

            // Escuchar las modificaciones del formulario

            document.querySelector("form").addEventListener(
                "input",
                calcularTotales
            );

            document.querySelector("#tipoIVA").addEventListener(
                "change",
                calcularTotales
            );

            calcularTotales();

        </script>

    </body>
</html>