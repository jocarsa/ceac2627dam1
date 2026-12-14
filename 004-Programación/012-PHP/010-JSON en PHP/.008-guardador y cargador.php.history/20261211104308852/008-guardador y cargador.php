
<?php

/*
    Aplicación de facturación
    Versión 1.2
    Por Jose Vicente Carratala Sanchis

    - Programación orientada a objetos
    - Facturas editables
    - Persistencia mediante JSON
    - Organización de archivos por fecha
    - Listado y recuperación de facturas
*/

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
        $minombre = "",
        $misapellidos = "",
        $midireccion = "",
        $micodigopostal = "",
        $mipoblacion = "",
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
        return round($this->precio * $this->cantidad, 2);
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
        return round(
            $this->calcularBaseImponible()
            + $this->calcularIVA(),
            2
        );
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

function crearCliente($datos) {

    return new Cliente(
        $datos["nombre"] ?? "",
        $datos["apellidos"] ?? "",
        $datos["direccion"] ?? "",
        $datos["codigopostal"] ?? "",
        $datos["poblacion"] ?? "",
        $datos["nif"] ?? ""
    );
}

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

    foreach ($datos["productos"] ?? [] as $producto) {

        if (trim($producto["nombre"]) != "") {

            $factura->agregarProducto(
                new Producto(
                    trim($producto["nombre"]),
                    (float)$producto["precio"],
                    (int)$producto["cantidad"]
                )
            );

        }
    }

    return $factura;
}

// ==================================================
// 3. CONFIGURACIÓN DEL ALMACENAMIENTO
// ==================================================

date_default_timezone_set("Europe/Madrid");

$carpetaFacturas = __DIR__ . "/facturas";

if (!is_dir($carpetaFacturas)) {
    mkdir($carpetaFacturas, 0755, true);
}

$mensaje = "";
$error = "";
$archivoActual = "";

// ==================================================
// 4. GUARDAR UNA FACTURA
// ==================================================

function guardarFactura($factura, $carpetaFacturas) {

    // Comprobamos que el número sea válido

    if (!preg_match(
        "/^[a-zA-Z0-9_-]+$/",
        $factura->numero
    )) {
        throw new Exception(
            "El número de factura no es válido"
        );
    }

    // Comprobamos que la fecha sea válida

    $fecha = DateTime::createFromFormat(
        "!Y-m-d",
        $factura->fecha
    );

    if (
        !$fecha ||
        $fecha->format("Y-m-d") !== $factura->fecha
    ) {
        throw new Exception("Fecha no válida");
    }

    // Construimos la carpeta a partir de la fecha

    $carpeta = $carpetaFacturas
        . "/"
        . $fecha->format("Y/m/d");

    // Creamos las carpetas si no existen

    if (!is_dir($carpeta)) {

        if (!mkdir($carpeta, 0755, true)) {
            throw new Exception(
                "No se ha podido crear la carpeta"
            );
        }
    }

    // Construimos el nombre del archivo

    $ruta = $carpeta
        . "/"
        . $factura->numero
        . ".json";

    // Convertimos el objeto a JSON

    $json = json_encode(
        $factura,
        JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE
    );

    if ($json === false) {
        throw new Exception("Error al generar JSON");
    }

    // Abrimos el archivo

    $archivo = fopen($ruta, "c+");

    if ($archivo === false) {
        throw new Exception(
            "No se ha podido abrir el archivo"
        );
    }

    // Bloqueamos el archivo durante la escritura

    if (!flock($archivo, LOCK_EX)) {
        fclose($archivo);
        throw new Exception(
            "No se ha podido bloquear el archivo"
        );
    }

    // Vaciamos el contenido anterior

    ftruncate($archivo, 0);
    rewind($archivo);

    // Escribimos el contenido

    $escritos = fwrite($archivo, $json);

    fflush($archivo);
    flock($archivo, LOCK_UN);
    fclose($archivo);

    if ($escritos !== strlen($json)) {
        throw new Exception(
            "Error al escribir la factura"
        );
    }

    // Devolvemos la ruta relativa del archivo

    return $fecha->format("Y/m/d")
        . "/"
        . $factura->numero
        . ".json";
}

// ==================================================
// 5. COMPROBAR LA RUTA DE UNA FACTURA
// ==================================================

function obtenerRuta($carpetaFacturas, $archivo) {

    // Solo permitimos rutas con el formato esperado

    if (!preg_match(
        "~^\d{4}/\d{2}/\d{2}/[a-zA-Z0-9_-]+\.json$~",
        $archivo
    )) {
        throw new Exception("Ruta no válida");
    }

    $base = realpath($carpetaFacturas);
    $ruta = realpath($carpetaFacturas . "/" . $archivo);

    if (
        $base === false ||
        $ruta === false ||
        strpos($ruta, $base . DIRECTORY_SEPARATOR) !== 0 ||
        !is_file($ruta)
    ) {
        throw new Exception(
            "No se encuentra la factura"
        );
    }

    return $ruta;
}

// ==================================================
// 6. RECUPERAR UNA FACTURA
// ==================================================

function cargarFactura($carpetaFacturas, $archivo) {

    $ruta = obtenerRuta(
        $carpetaFacturas,
        $archivo
    );

    // Abrimos el archivo en modo lectura

    $fichero = fopen($ruta, "r");

    if ($fichero === false) {
        throw new Exception(
            "No se puede leer la factura"
        );
    }

    if (!flock($fichero, LOCK_SH)) {
        fclose($fichero);
        throw new Exception(
            "No se puede bloquear la factura"
        );
    }

    // Leemos todo el contenido

    $json = stream_get_contents($fichero);

    flock($fichero, LOCK_UN);
    fclose($fichero);

    // Convertimos JSON a array asociativo

    $datos = json_decode($json, true);

    if (
        !is_array($datos) ||
        !isset(
            $datos["numero"],
            $datos["fecha"],
            $datos["emisor"],
            $datos["cliente"],
            $datos["tipoIVA"]
        )
    ) {
        throw new Exception(
            "El archivo JSON no es válido"
        );
    }

    // Reconstruimos el objeto Factura

    return crearFactura($datos);
}

// ==================================================
// 7. LISTAR TODAS LAS FACTURAS
// ==================================================

function listarFacturas($carpetaFacturas) {

    $facturas = [];

    // Buscamos archivos en las carpetas de año/mes/día

    $archivos = glob(
        $carpetaFacturas . "/*/*/*/*.json"
    );

    foreach ($archivos ?: [] as $archivo) {

        // Obtenemos la ruta relativa

        $rutaRelativa = substr(
            $archivo,
            strlen($carpetaFacturas) + 1
        );

        try {

            $factura = cargarFactura(
                $carpetaFacturas,
                $rutaRelativa
            );

            $facturas[] = [
                "archivo" => $rutaRelativa,
                "numero" => $factura->numero,
                "fecha" => $factura->fecha,
                "cliente" => $factura->cliente
                    ->getNombreCompleto(),
                "total" => $factura->calcularTotal()
            ];

        } catch (Exception $e) {

            // Si un archivo está dañado,
            // continuamos con el siguiente

            continue;
        }
    }

    // Ordenamos por fecha y número descendente

    usort($facturas, function($a, $b) {

        $comparacion = strcmp(
            $b["fecha"],
            $a["fecha"]
        );

        if ($comparacion == 0) {
            return strnatcmp(
                $b["numero"],
                $a["numero"]
            );
        }

        return $comparacion;
    });

    return $facturas;
}

// ==================================================
// 8. GENERAR EL SIGUIENTE NÚMERO DE FACTURA
// ==================================================

function siguienteNumero($carpetaFacturas) {

    $anio = date("Y");
    $maximo = 0;

    $facturas = listarFacturas($carpetaFacturas);

    foreach ($facturas as $factura) {

        if (preg_match(
            "/^" . $anio . "-(\d+)$/",
            $factura["numero"],
            $coincidencias
        )) {

            $numero = (int)$coincidencias[1];

            if ($numero > $maximo) {
                $maximo = $numero;
            }
        }
    }

    return $anio . "-" . str_pad(
        $maximo + 1,
        3,
        "0",
        STR_PAD_LEFT
    );
}

// ==================================================
// 9. CREAR UNA NUEVA FACTURA
// ==================================================

function nuevaFactura($carpetaFacturas) {

    $emisor = new Cliente(
        "Jose Vicente",
        "Carratala Sanchis",
        "La calle de Jose Vicente",
        "46000",
        "Valencia",
        "12345678A"
    );

    $cliente = new Cliente();

    $factura = new Factura(
        siguienteNumero($carpetaFacturas),
        $cliente,
        $emisor
    );

    $factura->agregarProducto(
        new Producto("", 0, 1)
    );

    return $factura;
}

// ==================================================
// 10. CONTROLADOR PRINCIPAL
// ==================================================

$factura = nuevaFactura($carpetaFacturas);

// Si recibimos datos mediante POST, guardamos

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    try {

        $factura = crearFactura($_POST);

        $archivoAnterior = $_POST["archivo_actual"] ?? "";

        $archivoActual = $archivoAnterior;

        // Validamos los datos de los productos

        foreach ($factura->productos as $producto) {

            if (
                $producto->precio < 0 ||
                !is_finite($producto->precio) ||
                $producto->cantidad < 1
            ) {
                throw new Exception(
                    "Los datos de los productos no son válidos"
                );
            }
        }

        if (!in_array(
            $factura->tipoIVA,
            [0.21, 0.10, 0.04, 0.0],
            true
        )) {
            throw new Exception("Tipo de IVA no válido");
        }

        // Evitamos duplicar números de factura

        foreach (
            listarFacturas($carpetaFacturas)
            as $existente
        ) {

            if (
                $existente["numero"] === $factura->numero &&
                $existente["archivo"] !== $archivoAnterior
            ) {
                throw new Exception(
                    "Ya existe una factura con ese número"
                );
            }
        }

        // Comprobamos el archivo anterior

        $rutaAnterior = null;

        if ($archivoAnterior != "") {

            $rutaAnterior = obtenerRuta(
                $carpetaFacturas,
                $archivoAnterior
            );
        }

        // Guardamos la factura

        $archivoActual = guardarFactura(
            $factura,
            $carpetaFacturas
        );

        // Si hemos cambiado el número o la fecha,
        // eliminamos el antiguo archivo

        if (
            $rutaAnterior !== null &&
            $archivoAnterior !== $archivoActual
        ) {

            if (!unlink($rutaAnterior)) {
                throw new Exception(
                    "Factura guardada, pero no se pudo "
                    . "eliminar el archivo anterior"
                );
            }
        }

        // Redirigimos para evitar repetir el POST

        header(
            "Location: ?cargar="
            . urlencode($archivoActual)
            . "&guardada=1"
        );

        exit;

    } catch (Exception $e) {

        $error = $e->getMessage();

    }

// Si recibimos una ruta mediante GET, recuperamos

} elseif (isset($_GET["cargar"])) {

    try {

        $factura = cargarFactura(
            $carpetaFacturas,
            $_GET["cargar"]
        );

        $archivoActual = $_GET["cargar"];

        if (isset($_GET["guardada"])) {
            $mensaje = "Factura guardada correctamente";
        } else {
            $mensaje = "Factura recuperada correctamente";
        }

    } catch (Exception $e) {

        $error = $e->getMessage();

    }
}

// Obtenemos todas las facturas para el listado

$facturas = listarFacturas($carpetaFacturas);

?>

<!doctype html>
<html lang="es">

<head>

    <meta charset="utf-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <title>Gestión de facturas</title>

    <style>

        * {
            box-sizing: border-box;
        }

        html, body {
            margin: 0;
            padding: 0;
            width: 100%;
            min-height: 100%;
            font-family: Ubuntu, Arial, sans-serif;
            font-size: 13px;
            color: #334155;
            background: #e2e8f0;
        }

        body {
            display: flex;
        }

        /* PANEL LATERAL */

        aside {
            width: 280px;
            flex-shrink: 0;
            background: #1e293b;
            color: white;
            height: 100vh;
            position: sticky;
            top: 0;
            display: flex;
            flex-direction: column;
            padding: 20px;
        }

        aside h1 {
            font-size: 23px;
            margin: 0;
            color: white;
        }

        aside .version {
            font-size: 11px;
            color: #94a3b8;
            margin-top: 5px;
        }

        .nueva-factura {
            display: block;
            text-decoration: none;
            text-align: center;
            background: #2563eb;
            color: white;
            padding: 13px;
            border-radius: 7px;
            margin: 25px 0;
        }

        aside h2 {
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #94a3b8;
        }

        #buscador {
            background: #334155;
            color: white;
            border: 1px solid #475569;
            margin-bottom: 12px;
        }

        #buscador::placeholder {
            color: #94a3b8;
        }

        #listado {
            overflow-y: auto;
            flex: 1;
        }

        .factura-listado {
            display: block;
            background: #334155;
            color: white;
            text-decoration: none;
            padding: 14px;
            margin-bottom: 8px;
            border-radius: 7px;
            border: 1px solid transparent;
            transition: 0.2s;
        }

        .factura-listado:hover {
            background: #475569;
        }

        .factura-listado.activa {
            background: #475569;
            border-color: #60a5fa;
        }

        .factura-listado strong {
            font-size: 14px;
        }

        .factura-listado p {
            margin: 5px 0;
            color: #cbd5e1;
            font-size: 11px;
        }

        .factura-listado .importe {
            text-align: right;
            font-size: 15px;
            font-weight: bold;
            color: white;
        }

        .contador {
            padding-top: 15px;
            color: #94a3b8;
            font-size: 11px;
        }

        /* ZONA PRINCIPAL */

        #contenido {
            flex: 1;
            min-width: 0;
            padding: 30px;
        }

        #pagina {
            background: white;
            padding: 40px;
            margin: auto;
            width: 210mm;
            max-width: 100%;
            min-height: 297mm;
            box-shadow: 0 10px 40px #0002;
        }

        #pagina h1 {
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
            margin-bottom: 3px;
        }

        input, select {
            width: 100%;
            padding: 9px;
            border: 1px solid #e2e8f0;
            border-radius: 5px;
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

        /* TABLA DE PRODUCTOS */

        .tabla-contenedor {
            overflow-x: auto;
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
            width: 70px;
        }

        .precio {
            width: 100px;
        }

        /* TOTALES */

        #totales {
            width: 280px;
            max-width: 100%;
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

        /* BOTONES */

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

        /* MENSAJES */

        .mensaje {
            background: #dcfce7;
            color: #166534;
            padding: 12px;
            border-radius: 5px;
            margin-bottom: 20px;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
            padding: 12px;
            border-radius: 5px;
            margin-bottom: 20px;
        }

        .ruta-archivo {
            font-size: 10px;
            color: #94a3b8;
            overflow-wrap: anywhere;
            margin-bottom: 20px;
        }

        footer {
            margin-top: 50px;
            color: #64748b;
            font-size: 12px;
        }

        /* ADAPTACIÓN A MÓVILES */

        @media (max-width: 800px) {

            body {
                flex-direction: column;
            }

            aside {
                position: relative;
                width: 100%;
                height: auto;
            }

            #listado {
                max-height: 250px;
            }

            #contenido {
                padding: 10px;
            }

            #pagina {
                padding: 20px;
                min-height: 0;
            }

            header section {
                flex-direction: column;
            }
        }

        /* IMPRESIÓN */

        @page {
            size: A4;
            margin: 12mm;
        }

        @media print {

            html, body {
                background: white;
                display: block;
            }

            aside {
                display: none;
            }

            #contenido {
                padding: 0;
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

            button,
            .mensaje,
            .error,
            .no-imprimir {
                display: none !important;
            }

            header section {
                flex-direction: row;
            }
        }

    </style>

</head>

<body>

    <!-- ========================================== -->
    <!-- PANEL LATERAL DE FACTURAS                  -->
    <!-- ========================================== -->

    <aside>

        <h1>Facturación</h1>

        <div class="version">
            Gestión de facturas · v1.2
        </div>

        <a href="?" class="nueva-factura">
            + Nueva factura
        </a>

        <h2>Facturas guardadas</h2>

        <input
            type="search"
            id="buscador"
            placeholder="Buscar factura..."
        >

        <div id="listado">

            <?php foreach ($facturas as $elemento): ?>

                <a
                    class="factura-listado <?php
                        echo $archivoActual === $elemento["archivo"]
                            ? "activa"
                            : "";
                    ?>"
                    href="?cargar=<?php
                        echo urlencode($elemento["archivo"]);
                    ?>"
                >

                    <strong>
                        <?php echo escapar($elemento["numero"]); ?>
                    </strong>

                    <p>
                        <?php
                            echo date(
                                "d/m/Y",
                                strtotime($elemento["fecha"])
                            );
                        ?>
                    </p>

                    <p>
                        <?php echo escapar($elemento["cliente"]); ?>
                    </p>

                    <div class="importe">
                        <?php echo euros($elemento["total"]); ?>
                    </div>

                </a>

            <?php endforeach; ?>

            <?php if (count($facturas) == 0): ?>

                <p style="color:#94a3b8">
                    Todavía no hay facturas guardadas.
                </p>

            <?php endif; ?>

        </div>

        <div class="contador">
            <?php echo count($facturas); ?> facturas guardadas
        </div>

    </aside>

    <!-- ========================================== -->
    <!-- FORMULARIO PRINCIPAL                       -->
    <!-- ========================================== -->

    <div id="contenido">

        <div id="pagina">

            <?php if ($mensaje != ""): ?>

                <div class="mensaje">
                    <?php echo escapar($mensaje); ?>
                </div>

            <?php endif; ?>

            <?php if ($error != ""): ?>

                <div class="error">
                    <?php echo escapar($error); ?>
                </div>

            <?php endif; ?>

            <?php if ($archivoActual != ""): ?>

                <div class="ruta-archivo no-imprimir">
                    Archivo:
                    facturas/<?php echo escapar($archivoActual); ?>
                </div>

            <?php endif; ?>

            <form method="POST" action="?">

                <!-- Identificamos la factura original -->

                <input
                    type="hidden"
                    name="archivo_actual"
                    value="<?php echo escapar($archivoActual); ?>"
                >

                <header>

                    <h1>Factura</h1>

                    <div class="datos-factura">

                        <div>

                            <label>Número de factura</label>

                            <input
                                type="text"
                                name="numero"
                                pattern="[a-zA-Z0-9_-]+"
                                required
                                value="<?php
                                    echo escapar($factura->numero);
                                ?>"
                            >

                        </div>

                        <div>

                            <label>Fecha</label>

                            <input
                                type="date"
                                name="fecha"
                                required
                                value="<?php
                                    echo escapar($factura->fecha);
                                ?>"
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
                                    <?php
                                        echo $tipo == "emisor"
                                            ? "Emisor"
                                            : "Receptor";
                                    ?>
                                </h3>

                                <?php
                                    foreach ($campos as $campo => $titulo):
                                ?>

                                    <label>
                                        <?php echo escapar($titulo); ?>
                                    </label>

                                    <input
                                        type="text"
                                        name="<?php
                                            echo $tipo;
                                        ?>[<?php
                                            echo $campo;
                                        ?>]"
                                        value="<?php
                                            echo escapar($persona->$campo);
                                        ?>"
                                    >

                                <?php endforeach; ?>

                            </article>

                        <?php endforeach; ?>

                    </section>

                </header>

                <main>

                    <div class="tabla-contenedor">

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

                                <?php
                                foreach (
                                    $factura->productos as $i => $producto
                                ):
                                ?>

                                    <tr>

                                        <td>

                                            <input
                                                type="text"
                                                name="productos[<?php echo $i; ?>][nombre]"
                                                value="<?php
                                                    echo escapar($producto->nombre);
                                                ?>"
                                                placeholder="Producto"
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

                                            <?php
                                                echo euros(
                                                    $producto->getSubtotal()
                                                );
                                            ?>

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

                    </div>

                    <br>

                    <button
                        type="button"
                        class="secundario"
                        onclick="agregarProducto()"
                    >
                        + Añadir producto
                    </button>

                    <!-- TOTALES -->

                    <div id="totales">

                        <p>

                            <span>Base imponible:</span>

                            <span id="base">
                                <?php
                                    echo euros(
                                        $factura->calcularBaseImponible()
                                    );
                                ?>
                            </span>

                        </p>

                        <p>

                            <span>Tipo de IVA:</span>

                            <select name="tipoIVA" id="tipoIVA">

                                <?php
                                foreach ([0.21, 0.10, 0.04, 0] as $tipo):
                                ?>

                                    <option
                                        value="<?php echo $tipo; ?>"
                                        <?php
                                            if ($factura->tipoIVA == $tipo) {
                                                echo "selected";
                                            }
                                        ?>
                                    >
                                        <?php echo $tipo * 100; ?>%
                                    </option>

                                <?php endforeach; ?>

                            </select>

                        </p>

                        <p>

                            <span>IVA:</span>

                            <span id="iva">
                                <?php
                                    echo euros(
                                        $factura->calcularIVA()
                                    );
                                ?>
                            </span>

                        </p>

                        <p class="total">

                            <span>Total:</span>

                            <span id="total">
                                <?php
                                    echo euros(
                                        $factura->calcularTotal()
                                    );
                                ?>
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

                        <?php
                            echo $archivoActual == ""
                                ? "Guardar factura"
                                : "Actualizar factura";
                        ?>

                    </button>

                </div>

                <footer>

                    <p>Gracias por su compra.</p>

                </footer>

            </form>

        </div>

    </div>

    <!-- ========================================== -->
    <!-- JAVASCRIPT                                 -->
    <!-- ========================================== -->

    <script>

        let indice = <?php
            echo count($factura->productos);
        ?>;

        let modificado = false;

        const formulario = document.querySelector("form");

        // Formatear cantidades monetarias

        function euros(cantidad) {

            return cantidad.toLocaleString("es-ES", {
                style: "currency",
                currency: "EUR"
            });

        }

        // Calcular totales

        function calcularTotales() {

            // Trabajamos en céntimos

            let base = 0;

            let filas = document.querySelectorAll(
                "#productos tr"
            );

            filas.forEach(function(fila) {

                let nombre = fila.querySelector(
                    'input[type="text"]'
                ).value.trim();

                let cantidad = Number(
                    fila.querySelector(".cantidad").value
                );

                let precio = Number(
                    fila.querySelector(".precio").value
                );

                let subtotal = nombre !== ""
                    ? cantidad * Math.round(precio * 100)
                    : 0;

                fila.querySelector(".subtotal").textContent =
                    euros(subtotal / 100);

                base += subtotal;

            });

            let tipoIVA = Number(
                document.querySelector("#tipoIVA").value
            );

            let iva = Math.round(base * tipoIVA);

            let total = base + iva;

            document.querySelector("#base").textContent =
                euros(base / 100);

            document.querySelector("#iva").textContent =
                euros(iva / 100);

            document.querySelector("#total").textContent =
                euros(total / 100);

        }

        // Añadir producto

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

            modificado = true;

            calcularTotales();

            fila.querySelector("input").focus();

        }

        // Eliminar producto

        function eliminarProducto(boton) {

            boton.closest("tr").remove();

            modificado = true;

            calcularTotales();

        }

        // Detectar modificaciones

        formulario.addEventListener("input", function() {

            modificado = true;

            calcularTotales();

        });

        formulario.addEventListener("change", function() {

            modificado = true;

            calcularTotales();

        });

        // Cuando guardamos, desactivamos la advertencia

        formulario.addEventListener("submit", function() {

            modificado = false;

        });

        // Advertir si salimos sin guardar

        window.addEventListener("beforeunload", function(e) {

            if (modificado) {

                e.preventDefault();

                e.returnValue = "";

            }

        });

        // Buscador de facturas

        document.querySelector("#buscador")
            .addEventListener("input", function() {

                let texto = this.value.toLowerCase();

                let facturas = document.querySelectorAll(
                    ".factura-listado"
                );

                facturas.forEach(function(factura) {

                    let contenido = factura.textContent
                        .toLowerCase();

                    factura.style.display =
                        contenido.includes(texto)
                            ? ""
                            : "none";

                });

            });

        calcularTotales();

    </script>

</body>

</html>
