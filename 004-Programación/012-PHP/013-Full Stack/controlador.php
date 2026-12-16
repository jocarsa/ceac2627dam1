<?php

// Nos conectamos a la base de datos
$basededatos = new SQLite3('cuentos.db');

// Le pedimos algo a la base de datos
$resultado = $basededatos->query("SELECT * FROM cuentos");

// Creo una cadena que al principio no vale nada
$cadena = [];

// A la cadena le voy metiendo cada fila como array de PHP
while ($fila = $resultado->fetchArray(SQLITE3_ASSOC)) {
		$cadena[] = $fila; ////////// Esta es la linea importante
}

// Y ahora lo devuelvo como json
echo json_encode($cadena);

// Y cerramos la conexión
$basededatos->close();

?>