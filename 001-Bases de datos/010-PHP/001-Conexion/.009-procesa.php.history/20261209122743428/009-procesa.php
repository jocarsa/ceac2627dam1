<?php

// Nos conectamos a la base de datos///////////////////////
			$basededatos = new SQLite3('agenda.db');
      
      
      
      // Y cerramos la conexión///////////////////////////////////////////////////////
        $basededatos->close();