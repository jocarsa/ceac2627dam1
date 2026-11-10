
import requests
import time
import sqlite3
from lxml import html
from urllib.parse import urljoin, urldefrag

# Conectar con SQLite
conexion = sqlite3.connect("jocarsa-buscador.db")
cursor = conexion.cursor()

# Crear tabla si no existe
cursor.execute("""
CREATE TABLE IF NOT EXISTS paginas (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    url TEXT,
    titulo TEXT,
    descripcion TEXT
)
""")

conexion.commit()

# Conjunto de páginas visitadas
visitadas = set()


def inspecciona(url, profundidad=0, max_profundidad=3):

    if url in visitadas or profundidad > max_profundidad:
        return

    visitadas.add(url)

    print("  " * profundidad + "Inspeccionando:", url)

    try:
        # Esperar 2 segundos antes de cada petición
        time.sleep(2)

        contenido = requests.get(url, timeout=10)
        contenido.raise_for_status()

        # Convertir HTML
        arbol = html.fromstring(contenido.content)

        # Extraer título
        titulos = arbol.xpath("//title/text()")
        titulo = titulos[0].strip() if titulos else ""

        # Extraer descripción
        descripciones = arbol.xpath(
            "//meta[translate(@name, "
            "'ABCDEFGHIJKLMNOPQRSTUVWXYZ', "
            "'abcdefghijklmnopqrstuvwxyz')="
            "'description']/@content"
        )

        descripcion = (
            descripciones[0].strip()
            if descripciones else ""
        )

        # Guardar en SQLite
        cursor.execute("""
            INSERT INTO paginas (url, titulo, descripcion)
            VALUES (?, ?, ?)
        """, (url, titulo, descripcion))

        conexion.commit()

        print("  " * profundidad + "Guardada:", titulo)

        # Extraer enlaces
        enlaces = arbol.xpath("//a/@href")

        for enlace in enlaces:

            enlace = urljoin(url, enlace)
            enlace, _ = urldefrag(enlace)

            if enlace.startswith(("http://", "https://")):
                inspecciona(
                    enlace,
                    profundidad + 1,
                    max_profundidad
                )

    except requests.RequestException as error:
        print("Error:", error)


# Página inicial
url = "https://elmundo.es"

try:
    inspecciona(url)
finally:
    conexion.close()
