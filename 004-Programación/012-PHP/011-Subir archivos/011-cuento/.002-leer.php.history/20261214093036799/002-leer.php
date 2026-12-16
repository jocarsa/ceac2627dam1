<!doctype html>
<html lang="es">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
      body{
        font-family: sans-serif;
        background: #f0f0f0;
        padding: 20px;
        margin: 0;
      }

      /* Cuadrícula de páginas */
      .grid{
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
        gap: 20px;
      }

      .grid img{
        width: 100%;
        height: auto;
        border-radius: 8px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.2);
        cursor: pointer;
        transition: transform 0.3s;
      }

      .grid img:hover{
        transform: scale(1.03);
      }

      /* Ventana modal */
      dialog{
        border: none;
        border-radius: 10px;
        padding: 10px;
        background: white;
        max-width: 90vw;
        max-height: 90vh;
        overflow: visible;
      }

      dialog::backdrop{
        background: rgba(0,0,0,0.8);
        backdrop-filter: blur(5px);
      }

      dialog img{
        display: block;
        max-width: 85vw;
        max-height: 85vh;
        object-fit: contain;
        border-radius: 5px;
      }

      dialog button{
        position: absolute;
        top: -15px;
        right: -15px;
        width: 35px;
        height: 35px;
        border: none;
        border-radius: 50%;
        background: crimson;
        color: white;
        font-size: 20px;
        cursor: pointer;
      }
    </style>
  </head>
  <body>

    <h1>Mi cuento infantil</h1>

    <div class="grid">
      <?php

        // Nos conectamos a la base de datos
        $basededatos = new SQLite3('fotos.db');

        // Le pedimos algo a la base de datos
        $resultado = $basededatos->query(
          "SELECT * FROM fotosypersonas"
        );

        // Devolvemos el resultado en pantalla
        while ($fila = $resultado->fetchArray(SQLITE3_ASSOC)) {
          echo "<img src='fotos/".htmlspecialchars(
            $fila['foto'], ENT_QUOTES, 'UTF-8'
          )."' alt='Página del cuento'>";
        }

        // Cerramos la conexión
        $basededatos->close();

      ?>
    </div>

    <!-- Ventana modal -->
    <dialog>
      <button aria-label="Cerrar">×</button>
      <img src="" alt="Página ampliada">
    </dialog>

    <script>

      let modal = document.querySelector("dialog");
      let imagenModal = document.querySelector("dialog img");
      let imagenes = document.querySelectorAll(".grid img");

      // Abrimos la imagen seleccionada
      imagenes.forEach(function(imagen){
        imagen.onclick = function(){
          imagenModal.src = this.src;
          modal.showModal();
        }
      });

      // Cerramos mediante el botón
      document.querySelector("dialog button").onclick = function(){
        modal.close();
      }

      // Cerramos al pulsar fuera de la imagen
      modal.onclick = function(evento){
        if(evento.target == modal){
          modal.close();
        }
      }

    </script>

  </body>
</html>