import requests

ruta = "http://localhost:11434/api/generate" 	# Defino la ruta 
modelo = "qwen3.5:0.8b"												# Elijo un modelo
pregunta = "Hola quien eres?"									# Establezco una pregunta
flujo = False																	# Elijo stream
r = requests.post(ruta, json={
    "model":modelo,
    "prompt": pregunta,
    "stream": flujo
})																						# Hago una petición
print(r.json()["response"])										# Imprime la respuesta