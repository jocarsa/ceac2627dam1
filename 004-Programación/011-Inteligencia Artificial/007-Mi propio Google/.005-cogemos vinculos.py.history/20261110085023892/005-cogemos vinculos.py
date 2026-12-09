import requests
from lxml import html

url = "https://jocarsa.com"

contenido = requests.get(url, timeout=10)
contenido.raise_for_status()

arbol = html.fromstring(contenido.content)

enlaces = arbol.xpath("//a/@href")						# Seleccionamos todos los enlaces <a> y cogemos su href

for enlace in enlaces:												# Para cada uno de los enlaces
    print(enlace)															# Imprime el enlace