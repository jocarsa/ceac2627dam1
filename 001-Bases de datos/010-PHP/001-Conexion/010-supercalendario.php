
<?php

  // Nos conectamos a la base de datos /////////////////////////

  $basededatos = new SQLite3('agenda.db');

  // Declaro los días de la semana ////////////////////////////

  $diasdelasemana = [
    'lunes',
    'martes',
    'miércoles',
    'jueves',
    'viernes',
    'sábado',
    'domingo'
  ];

  // Si recibo un formulario, inserto el evento ///////////////

  if($_SERVER['REQUEST_METHOD'] == 'POST'){

    $dia = $_POST['diadelasemana'] ?? '';
    $inicio = filter_var($_POST['horainicio'] ?? '', FILTER_VALIDATE_INT);
    $final = filter_var($_POST['horafinal'] ?? '', FILTER_VALIDATE_INT);
    $nombre = trim($_POST['nombre'] ?? '');
    $color = $_POST['color'] ?? '';

    // Compruebo que los datos sean correctos

    if(
      in_array($dia, $diasdelasemana, true) &&
      $inicio !== false &&
      $final !== false &&
      $inicio >= 0 &&
      $inicio <= 23 &&
      $final <= 24 &&
      $final > $inicio &&
      $nombre !== '' &&
      preg_match('/^#[0-9a-fA-F]{6}$/', $color)
    ){

      $consulta = $basededatos->prepare("
        INSERT INTO eventos (
          diadelasemana,
          horainicio,
          horafinal,
          nombre,
          color
        )
        VALUES (
          :dia,
          :inicio,
          :final,
          :nombre,
          :color
        )
      ");

      $consulta->bindValue(':dia', $dia, SQLITE3_TEXT);
      $consulta->bindValue(':inicio', (string)$inicio, SQLITE3_TEXT);
      $consulta->bindValue(':final', (string)$final, SQLITE3_TEXT);
      $consulta->bindValue(':nombre', $nombre, SQLITE3_TEXT);
      $consulta->bindValue(':color', $color, SQLITE3_TEXT);

      $resultado = $consulta->execute();

      if($resultado !== false){

        $resultado->finalize();
        $consulta->close();
        $basededatos->close();

        // Recargo la página para evitar inserciones duplicadas

        header("Location: ".$_SERVER['SCRIPT_NAME']);
        exit;

      }

      $error = "No se ha podido guardar el evento.";

    }else{

      $error = "Comprueba los datos del evento.";

    }

  }

?>
<!doctype html>
<html lang="es">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Semanario</title>

    <style>

      /* Diseño general ////////////////////////////////////// */

      html,body{
        width:100%;
        height:100%;
        padding:0px;
        margin:0px;
        background:#e9edf2;
        font-family:Arial,sans-serif;
      }

      body{
        display:flex;
        align-items:center;
        justify-content:center;
      }

      main{
        width:95%;
        max-width:1400px;
        height:90vh;
        background:white;
        padding:20px;
        box-sizing:border-box;
        border-radius:15px;
        box-shadow:0px 10px 40px rgba(0,0,0,0.1);
      }

      /* Semanario /////////////////////////////////////////// */

      .semana{
        display:flex;
        justify-content:space-between;
        height:100%;
        gap:5px;
      }

      section article{
        width:100%;
        min-width:0px;
        height:100%;
        display:flex;
        flex-direction:column;
        text-align:center;
        text-transform:capitalize;
        font-weight:bold;
        font-size:14px;
        color:#344054;
        gap:0px;
      }

      section article div{
        position:relative;
        flex:1;
        min-height:0px;
        font-size:9px;
        font-weight:normal;
        color:#98a2b3;
        text-align:left;
        padding-left:4px;
        box-sizing:border-box;
        border-top:1px solid #e9edf2;
        background:#fafbfc;
        cursor:pointer;
        transition:background 0.2s;
      }

      section article div:first-of-type{
        margin-top:15px;
      }

      section article:nth-child(6) div,
      section article:nth-child(7) div{
        background:#f0f3f8;
      }

      section article div:hover{
        background:#dbeafe;
      }

      section article div:hover::after{
        content:"+";
        position:absolute;
        right:8px;
        top:50%;
        transform:translateY(-50%);
        color:#2563eb;
        font-size:16px;
        font-weight:bold;
      }

      /* Eventos ///////////////////////////////////////////// */

      aside{
        position:absolute;
        top:0px;
        left:30px;
        right:3px;
        z-index:1;
        color:white;
        font-family:Arial,sans-serif;
        font-size:11px;
        padding:3px 6px;
        border-radius:5px;
        font-weight:bold;
        box-sizing:border-box;
        text-align:left;
        text-transform:none;
        display:flex;
        align-items:center;
        overflow:hidden;
        box-shadow:0px 2px 4px rgba(0,0,0,0.1);
        transition:filter 0.2s;
        cursor:pointer;
      }

      aside:hover{
        filter:brightness(1.1);
        z-index:2;
      }

      /* Ventana modal /////////////////////////////////////// */

      dialog{
        border:0px;
        border-radius:16px;
        padding:30px;
        width:400px;
        max-width:calc(100vw - 80px);
        box-shadow:0px 20px 80px rgba(0,0,0,0.25);
        color:#344054;
      }

      dialog::backdrop{
        background:rgba(15,23,42,0.5);
        backdrop-filter:blur(4px);
      }

      dialog h2{
        margin:0px 0px 8px 0px;
        font-size:24px;
        color:#1e293b;
      }

      dialog .descripcion{
        color:#64748b;
        font-size:13px;
        margin-bottom:25px;
      }

      dialog form{
        display:flex;
        flex-direction:column;
        gap:8px;
      }

      dialog label{
        font-size:13px;
        font-weight:bold;
        margin-top:8px;
      }

      dialog input,
      dialog select{
        width:100%;
        padding:12px;
        border:1px solid #d0d5dd;
        border-radius:8px;
        box-sizing:border-box;
        font-family:inherit;
        font-size:14px;
        background:#fafbfc;
        outline:none;
      }

      dialog input:focus,
      dialog select:focus{
        border-color:#2563eb;
        box-shadow:0px 0px 0px 3px #dbeafe;
      }

      dialog input[type="color"]{
        height:45px;
        padding:4px;
        cursor:pointer;
      }

      .horas{
        display:flex;
        gap:15px;
      }

      .horas > div{
        flex:1;
        min-width:0px;
        display:flex;
        flex-direction:column;
        gap:8px;
      }

      .botones{
        display:flex;
        justify-content:flex-end;
        gap:10px;
        margin-top:20px;
      }

      button{
        padding:12px 20px;
        border:0px;
        border-radius:8px;
        font-weight:bold;
        cursor:pointer;
        transition:background 0.2s;
      }

      .cancelar{
        background:#e9edf2;
        color:#344054;
      }

      .cancelar:hover{
        background:#d0d5dd;
      }

      .guardar{
        background:#2563eb;
        color:white;
      }

      .guardar:hover{
        background:#1d4ed8;
      }

      .cerrar{
        position:absolute;
        top:15px;
        right:15px;
        background:transparent;
        color:#64748b;
        padding:5px 10px;
        font-size:20px;
      }

      .error{
        background:#fee2e2;
        color:#991b1b;
        padding:10px;
        border-radius:8px;
        font-size:13px;
      }

    </style>
  </head>

  <body>

    <main>

      <?php

        // Pinto el semanario /////////////////////////////////

        echo '<section class="semana" id="s1">';

        // Recorro los días de la semana

        foreach($diasdelasemana as $dia){

          echo '<article>'.$dia;

          // Recorro las horas del día

          for($hora = 0;$hora <= 23;$hora++){

            // Añado atributos data para identificar cada celda

            echo '<div
              class="celda"
              data-dia="'.$dia.'"
              data-hora="'.$hora.'"
            >';

            echo $hora.":00";

            // Busco los eventos de ese día y esa hora

            $resultado = $basededatos->query("
              SELECT * FROM eventos
              WHERE
              diadelasemana = '".$dia."'
              AND
              horainicio = '".$hora."'
            ");

            // Recorro los eventos encontrados

            while($fila = $resultado->fetchArray(SQLITE3_ASSOC)){

              // Calculo la duración del evento

              $duracion = (int)$fila['horafinal']
                        - (int)$fila['horainicio'];

              // Compruebo el color

              $color = preg_match(
                '/^#[0-9a-fA-F]{6}$/',
                $fila['color']
              ) ? $fila['color'] : '#2563eb';

              // Pinto el evento

              echo '<aside style="
                background:'.$color.';
                height:calc('.($duracion*100).'% - 2px);
              ">';

              echo htmlspecialchars(
                $fila['nombre'],
                ENT_QUOTES,
                'UTF-8'
              );

              echo '</aside>';

            }

            $resultado->finalize();

            echo '</div>';

          }

          echo '</article>';

        }

        echo '</section>';

        // Cierro la conexión con la base de datos

        $basededatos->close();

      ?>

    </main>

    <!-- Ventana modal ////////////////////////////////////// -->

    <dialog id="modal">

      <button type="button" class="cerrar" id="cerrar">
        &times;
      </button>

      <h2>Nuevo evento</h2>

      <p class="descripcion">
        Añade una actividad a tu calendario semanal.
      </p>

      <?php if(isset($error)){ ?>
        <p class="error">
          <?= htmlspecialchars($error) ?>
        </p>
      <?php } ?>

      <!-- El formulario se envía al propio archivo PHP -->

      <form method="POST">

        <label for="diadelasemana">
          Día de la semana
        </label>

        <select name="diadelasemana" id="diadelasemana">

          <?php

            foreach($diasdelasemana as $dia){

              echo '<option value="'.$dia.'">';
              echo ucfirst($dia);
              echo '</option>';

            }

          ?>

        </select>

        <div class="horas">

          <div>

            <label for="horainicio">
              Hora de inicio
            </label>

            <input
              type="number"
              min="0"
              max="23"
              name="horainicio"
              id="horainicio"
              required
            >

          </div>

          <div>

            <label for="horafinal">
              Hora de finalización
            </label>

            <input
              type="number"
              min="1"
              max="24"
              name="horafinal"
              id="horafinal"
              required
            >

          </div>

        </div>

        <label for="nombre">
          Nombre del evento
        </label>

        <input
          type="text"
          name="nombre"
          id="nombre"
          placeholder="Ej. Clase de programación"
          required
        >

        <label for="color">
          Color del evento
        </label>

        <input
          type="color"
          name="color"
          id="color"
          value="#2563eb"
        >

        <div class="botones">

          <button
            type="button"
            class="cancelar"
            id="cancelar"
          >
            Cancelar
          </button>

          <button type="submit" class="guardar">
            Guardar evento
          </button>

        </div>

      </form>

    </dialog>

    <script>

      // Selecciono los elementos /////////////////////////////

      let modal = document.querySelector("#modal");
      let celdas = document.querySelectorAll(".celda");

      let dia = document.querySelector("#diadelasemana");
      let inicio = document.querySelector("#horainicio");
      let final = document.querySelector("#horafinal");
      let nombre = document.querySelector("#nombre");

      // Recorro todas las celdas del semanario ///////////////

      celdas.forEach(function(celda){

        celda.onclick = function(evento){

          // Si pulso un evento existente, no abro el formulario

          if(evento.target.closest("aside")){
            return;
          }

          // Obtengo el día y la hora de la celda pulsada

          dia.value = this.dataset.dia;
          inicio.value = this.dataset.hora;

          // Por defecto, el evento dura una hora

          final.value = Number(this.dataset.hora) + 1;
          final.min = Number(inicio.value) + 1;

          // Limpio el nombre del evento

          nombre.value = "";

          // Abro la ventana modal

          modal.showModal();

          // Coloco el cursor en el nombre

          nombre.focus();

        }

      });

      // Compruebo la hora de finalización ////////////////////

      inicio.oninput = function(){

        final.min = Number(inicio.value) + 1;

        if(Number(final.value) <= Number(inicio.value)){

          final.value = Number(inicio.value) + 1;

        }

      }

      // Cierro el modal con los botones //////////////////////

      document.querySelector("#cancelar").onclick = function(){

        modal.close();

      }

      document.querySelector("#cerrar").onclick = function(){

        modal.close();

      }

      // Cierro el modal si pulso fuera de él /////////////////

      modal.onclick = function(evento){

        if(evento.target === modal){

          modal.close();

        }

      }

      // Si PHP devuelve un error, vuelvo a abrir el modal

      <?php if(isset($error)){ ?>

        modal.showModal();

      <?php } ?>

    </script>

  </body>
</html>
