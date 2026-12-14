<!doctype html>
<html>
  <head>
  </head>
  <body>
    <form action="procesamultipagina.php" method="POST" enctype="multipart/form-data">
      <label for="nombre">Introduce el nombre del cuento</label>
      <input type="text" name="nombre" id="nombre">
      
      <?php 
        for($pagina = 1;$pagina<=5;$pagina++){
          echo '
            <label for="pagina'.$pagina.'">Introduce la página '.$pagina.'</label>
            <input type="file" name="pagina'.$pagina.'" id="pagina'.$pagina.'">
          ';
        }
      ?>
    
      <input type="submit">
    </form>
  </body>
</html>