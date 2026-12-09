PHP es un lenguaje específicamente pensado para trabajar en un servidor web
Y para darnos contenido web

A diferencia de Python no se puede ejecutar en cualquier carpeta
Se debe ejecutar en la carpeta de publicación de Apache / NGINX

Linux:
/var/www/html/[y aqui dentro lo que quieras]

Window + XAMPP:
C:\xampp\htdocs\[y aqui dentro lo que quieras]

Hay una conversión que hay que hacer:

Si tu publicas un script php en la carpeta:
/var/www/html/prueba1/script.php
C:\xampp\htdocs\prueba1\scrript.php

NO se puede abrir con 
file:///var/www/html/prueba1/script.php - Así NO va a funcionar
http://localhost/prueba1/script.php - Así SI que va a funcionar

