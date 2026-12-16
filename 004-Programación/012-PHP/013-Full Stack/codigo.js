let principal = document.querySelector("main")
fetch("controlador.php")												// LLamo al controlador.php
.then(function(retorno){return retorno.json()})	// Lo que sea que venga, viene como JSON
.then(function(datos){													// Ahora llegan los datos
	console.log(datos)														// De momento los pinto en la consola
  datos.forEach(function(cuento){								// Como datos es un array lo recorro
    principal.innerHTML += `
      <article>
        <h3>`+cuento.titulo+`</h3>
        <p>`+cuento.autores+`</p>
      </article>
    `																						// Al principal le encadeno un articulo
  })
})	