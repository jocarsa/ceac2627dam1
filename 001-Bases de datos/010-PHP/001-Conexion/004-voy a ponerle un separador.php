<?php

// Nos conectamos a la base de datos
$basededatos = new SQLite3('agenda.db');

// Le pedimos algo a la base de datos
$resultado = $basededatos->query("SELECT * FROM eventos");

// Devolvemos el resultado en pantalla
while ($fila = $resultado->fetchArray(SQLITE3_ASSOC)) {
		// Fila es un array asi que lo vomitamos en pantalla
    var_dump($fila);
    echo "<hr>";
}

// Y cerramos la conexión
$basededatos->close();

?>