Hola yo te voy a procesar

<?php
// unix epoch
$epoca = date('U');

// Muevo el archivo a la carpeta
move_uploaded_file(
    $_FILES["foto"]["tmp_name"],
    "fotos/".($epoca.basename($_FILES["foto"]["name"]))
  );

// Nos conectamos a la base de datos
$basededatos = new SQLite3('fotos.db');

// Le pedimos algo a la base de datos
$resultado = $basededatos->exec("
	INSERT INTO fotosypersonas VALUES(
  	NULL,
    '".$_POST['nombre']."',
    '".($epoca.basename($_FILES["foto"]["name"]))."'
  )");

// Y cerramos la conexión
$basededatos->close();

?>