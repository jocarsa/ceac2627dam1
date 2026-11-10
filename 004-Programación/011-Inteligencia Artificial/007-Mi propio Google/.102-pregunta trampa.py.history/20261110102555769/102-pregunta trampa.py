from flask import Flask, render_template,request

aplicacion = Flask("__name__") 

@aplicacion.route("/")
def inicio():
  return render_template("buscador.html")

@aplicacion.route("/buscar")
def buscar():
  return render_template("resultados.html",methods=['POST'])
  
if __name__ == "__main__":
  aplicacion.run()