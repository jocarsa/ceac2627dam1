
import requests
import re
import ast
import time
from pathlib import Path

# CONFIGURACIÓN
RUTA = "http://localhost:11434/api/generate"
MODELO = "qwen2.5-coder:3b"
ARCHIVO = Path("miprograma.py")
MAX_INTENTOS = 3

PREGUNTA = """
Eres un desarrollador experto en Python, Flask, HTML, CSS y JavaScript.

Genera una aplicación web completa en UN ÚNICO archivo Python.

REGLAS OBLIGATORIAS:

1. Devuelve exclusivamente código Python ejecutable.
2. No incluyas Markdown ni fences.
3. No incluyas explicaciones ni comentarios.
4. No generes archivos adicionales.
5. No utilices carpetas templates ni static.
6. No utilices render_template.
7. No utilices render_template_string con archivos externos.
8. Todo el HTML debe estar embebido en una cadena Python.
9. Todo el CSS debe estar dentro del HTML.
10. Todo el JavaScript debe estar dentro del HTML.
11. Utiliza Flask.
12. Incluye todos los imports necesarios.
13. La aplicación debe arrancar mediante:

if __name__ == "__main__":
    app.run(debug=True)

14. La primera línea debe ser Python válido.
15. La aplicación debe poder ejecutarse directamente.

TAREA:

Crea una calculadora de IVA con Flask.

REQUISITOS FUNCIONALES:

- Formulario para introducir una cantidad.
- Selector de IVA: 4%, 10% y 21%.
- Calcular base imponible, cuota de IVA y total.
- Considerar la cantidad introducida como base imponible.
- Mostrar los resultados en la misma página.
- Validar los datos introducidos.
- Evitar cantidades negativas.
- Mostrar importes con dos decimales.
- Utilizar una interfaz moderna y atractiva.
- Diseño responsive.
- HTML y CSS embebidos en Python.
- Todo en un único archivo.

DEVUELVE ÚNICAMENTE CÓDIGO PYTHON.
"""

SISTEMA = """
Eres un generador profesional de aplicaciones Python.

Tu salida se guarda directamente como un archivo .py.

REGLAS ABSOLUTAS:
- Devuelve únicamente código Python.
- Nunca utilices Markdown.
- Nunca utilices bloques de código.
- Nunca escribas explicaciones.
- Nunca escribas comentarios.
- Nunca generes archivos adicionales.
- Todo debe estar contenido en un único archivo.
- El código debe ser sintácticamente correcto.
- Utiliza Flask para aplicaciones web.
- El HTML, CSS y JavaScript deben estar embebidos.
"""

def limpiar_codigo(texto):
    texto = texto.strip()

    texto = re.sub(
        r"^\s*```(?:python|py)?\s*\n",
        "",
        texto,
        flags=re.IGNORECASE
    )

    texto = re.sub(
        r"\n?\s*```\s*$",
        "",
        texto
    )

    return texto.strip()


def generar_codigo(prompt):
    respuesta = requests.post(
        RUTA,
        json={
            "model": MODELO,
            "system": SISTEMA,
            "prompt": prompt,
            "stream": False,
            "options": {
                "temperature": 0,
                "num_ctx": 8192,
                "num_predict": 4096
            }
        },
        timeout=300
    )

    respuesta.raise_for_status()

    datos = respuesta.json()

    if "response" not in datos:
        raise ValueError(
            "Ollama no ha devuelto el campo response"
        )

    return limpiar_codigo(datos["response"])


def validar_codigo(codigo):
    errores = []

    if not codigo:
        return ["La respuesta está vacía"]

    try:
        arbol = ast.parse(codigo)
        compile(codigo, str(ARCHIVO), "exec")
    except SyntaxError as error:
        return [
            f"Error de sintaxis en línea {error.lineno}: "
            f"{error.msg}"
        ]

    imports_flask = False
    existe_app = False
    existe_ruta = False
    existe_html = False
    existe_arranque = False

    for nodo in ast.walk(arbol):

        if isinstance(nodo, ast.ImportFrom):
            if nodo.module == "flask":
                imports_flask = True

        if isinstance(nodo, ast.Import):
            for alias in nodo.names:
                if alias.name == "flask":
                    imports_flask = True

        if isinstance(nodo, ast.Assign):
            for destino in nodo.targets:
                if (
                    isinstance(destino, ast.Name)
                    and destino.id == "app"
                ):
                    existe_app = True

        if isinstance(nodo, (ast.FunctionDef, ast.AsyncFunctionDef)):
            for decorador in nodo.decorator_list:
                if isinstance(decorador, ast.Call):
                    funcion = decorador.func
                    if (
                        isinstance(funcion, ast.Attribute)
                        and funcion.attr == "route"
                    ):
                        existe_ruta = True

        if isinstance(nodo, ast.Constant):
            if isinstance(nodo.value, str):
                contenido = nodo.value.lower()
                if (
                    "<html" in contenido
                    and "<style" in contenido
                ):
                    existe_html = True

        if isinstance(nodo, ast.If):
            if (
                isinstance(nodo.test, ast.Compare)
                and isinstance(nodo.test.left, ast.Name)
                and nodo.test.left.id == "__name__"
            ):
                existe_arranque = True

    if not imports_flask:
        errores.append("Falta importar Flask")

    if not existe_app:
        errores.append("Falta la variable app")

    if not existe_ruta:
        errores.append("No se ha encontrado ninguna ruta Flask")

    if not existe_html:
        errores.append("No se ha encontrado HTML y CSS embebido")

    if not existe_arranque:
        errores.append(
            "Falta el bloque if __name__ == '__main__'"
        )

    prohibidos = [
        "render_template(",
        "open(",
        "os.makedirs(",
        "Path(",
    ]

    for prohibido in prohibidos:
        if prohibido in codigo:
            errores.append(
                f"Se ha encontrado una operación prohibida: {prohibido}"
            )

    return errores


def construir_prompt_correccion(codigo, errores):
    lista_errores = "\n".join(
        f"- {error}" for error in errores
    )

    return f"""
El código Python que has generado contiene errores.

Debes corregirlo y devolver el archivo COMPLETO.

ERRORES DETECTADOS:

{lista_errores}

CÓDIGO ORIGINAL:

{codigo}

INSTRUCCIONES:

1. Corrige todos los errores.
2. Conserva los requisitos originales.
3. Devuelve el código completo.
4. No utilices Markdown.
5. No incluyas explicaciones.
6. No incluyas comentarios.
7. Todo debe estar en un único archivo Python.
8. El resultado debe ser ejecutable directamente.

DEVUELVE ÚNICAMENTE CÓDIGO PYTHON.
"""


def main():
    print("=" * 60)
    print("GENERADOR AUTOMÁTICO DE APLICACIONES PYTHON")
    print("=" * 60)
    print(f"Modelo: {MODELO}")
    print(f"Archivo de salida: {ARCHIVO}")
    print(f"Intentos máximos: {MAX_INTENTOS}")
    print()

    prompt_actual = PREGUNTA
    inicio_total = time.time()

    for intento in range(1, MAX_INTENTOS + 1):
        print(f"[{intento}/{MAX_INTENTOS}] Generando código...")

        inicio = time.time()

        try:
            codigo = generar_codigo(prompt_actual)

        except requests.RequestException as error:
            print(f"Error de conexión con Ollama: {error}")
            return

        except (ValueError, KeyError) as error:
            print(f"Error en la respuesta: {error}")
            return

        duracion = time.time() - inicio

        print(f"Generación completada en {duracion:.2f} segundos")
        print(f"Longitud: {len(codigo)} caracteres")
        print("Validando código...")

        errores = validar_codigo(codigo)

        if not errores:
            ARCHIVO.write_text(
                codigo + "\n",
                encoding="utf-8"
            )

            duracion_total = time.time() - inicio_total

            print()
            print("=" * 60)
            print("APLICACIÓN GENERADA CORRECTAMENTE")
            print("=" * 60)
            print(f"Archivo: {ARCHIVO.resolve()}")
            print(f"Modelo: {MODELO}")
            print(f"Intentos utilizados: {intento}")
            print(f"Tiempo total: {duracion_total:.2f} segundos")
            print()
            print("Para ejecutar:")
            print(f"python {ARCHIVO}")
            print()
            return

        print("Se han encontrado errores:")

        for error in errores:
            print(f"  - {error}")

        if intento < MAX_INTENTOS:
            print("Solicitando autocorrección al modelo...")
            prompt_actual = construir_prompt_correccion(
                codigo,
                errores
            )
            print()

    print()
    print("=" * 60)
    print("NO SE HA PODIDO GENERAR UN ARCHIVO VÁLIDO")
    print("=" * 60)
    print("Se han agotado los intentos de autocorrección.")
    print("No se ha sobrescrito el archivo de salida.")


if __name__ == "__main__":
    main()
