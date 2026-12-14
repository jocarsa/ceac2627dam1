Hola yo te voy a procesar

<?php
// unix epoch
$epoca = date('U');

// Muevo el archivo a la carpeta
move_uploaded_file(
    $_FILES["pagina1"]["tmp_name"],
    "fotos/".($epoca.basename($_FILES["pagina1"]["name"]))
  );
  move_uploaded_file(
    $_FILES["pagina2"]["tmp_name"],
    "fotos/".($epoca.basename($_FILES["pagina2"]["name"]))
  );
  move_uploaded_file(
    $_FILES["pagina3"]["tmp_name"],
    "fotos/".($epoca.basename($_FILES["pagina3"]["name"]))
  );
  move_uploaded_file(
    $_FILES["pagina4"]["tmp_name"],
    "fotos/".($epoca.basename($_FILES["pagina4"]["name"]))
  );
  move_uploaded_file(
    $_FILES["pagina5"]["tmp_name"],
    "fotos/".($epoca.basename($_FILES["pagina5"]["name"]))
  );

// Nos conectamos a la base de datos
$basededatos = new SQLite3('fotos.db');

// Le pedimos algo a la base de datos
$resultado = $basededatos->exec("
	INSERT INTO fotosypersonas VALUES(
  	NULL,
    '".$_POST['nombre']."',
    '".($epoca.basename($_FILES["pagina1"]["name"]))."'
  )");
  
  $resultado = $basededatos->exec("
	INSERT INTO fotosypersonas VALUES(
  	NULL,
    '".$_POST['nombre']."',
    '".($epoca.basename($_FILES["pagina2"]["name"]))."'
  )");
  
  $resultado = $basededatos->exec("
	INSERT INTO fotosypersonas VALUES(
  	NULL,
    '".$_POST['nombre']."',
    '".($epoca.basename($_FILES["pagina3"]["name"]))."'
  )");
    
  $resultado = $basededatos->exec("
	INSERT INTO fotosypersonas VALUES(
  	NULL,
    '".$_POST['nombre']."',
    '".($epoca.basename($_FILES["pagina4"]["name"]))."'
  )");
    
  $resultado = $basededatos->exec("
	INSERT INTO fotosypersonas VALUES(
  	NULL,
    '".$_POST['nombre']."',
    '".($epoca.basename($_FILES["pagina5"]["name"]))."'
  )");
// Y cerramos la conexión
$basededatos->close();

?>