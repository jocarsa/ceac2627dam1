Hola yo te voy a procesar

<?php
// Muevo el archivo a la carpeta
move_uploaded_file(
    $_FILES["archivo"]["tmp_name"],
    "subidas/".basename($_FILES["archivo"]["name"])
  );

// Nos conectamos a la base de datos
$basededatos = new SQLite3('fotos.db');

// Le pedimos algo a la base de datos
$resultado = $basededatos->exec("
	INSERT INTO fotosypersonas VALUES(
  	NULL,
    '".$_POST['nombre']."',
    ''
  )");

// Y cerramos la conexión
$basededatos->close();

?>