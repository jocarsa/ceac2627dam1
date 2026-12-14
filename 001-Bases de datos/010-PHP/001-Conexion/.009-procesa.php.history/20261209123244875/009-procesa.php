<?php

$basededatos = new SQLite3('agenda.db');
      
$basededatos->exec("
      INSERT INTO eventos
     	VALUES (
      	NULL,
        '".$_POST['diadelasemana']."',
        '".$_POST['horainicio']."',
        '".$_POST['horafinal']."',
        '".$_POST['nombre']."',
        '".$_POST['color']."'
      )
      ");
      
$basededatos->close();