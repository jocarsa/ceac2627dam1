from flask import Flask, render_template_string, request

app = Flask(__name__)

@app.route('/', methods=['GET', 'POST'])
def index():
    price = 0
    iva = 0
    total = 0

    if request.method == 'POST':
        price = float(request.form['price'])
        iva = float(request.form['iva'])

        total = price * (1 + (iva / 100))

    html = """
        <!DOCTYPE html>
        <html>
        <head>
            <title>Calculadora de IVA</title>
        </head>
        <body>
            <h1>Calculadora de IVA</h1>
            <form method="POST">
                <label for="price">Precio:</label>
                <input type="number" name="price" value="{{ price }}">
                <label for="iva">IVA:</label>
                <input type="number" name="iva" value="{{ iva }}">
                <input type="submit" value="Calcular">
            </form>
            <p>Total: {{ total }}</p>
        </body>
        </html>
    """

    return render_template_string(html, price=price, iva=iva, total=total)

if __name__ == '__main__':
    app.run(debug=True)
