from flask import Flask, render_template, request

app = Flask(__name__)

@app.route('/', methods=['GET', 'POST'])
def iva_calculator():
    error = None
    result = None

    if request.method == 'POST':
        amount = float(request.form['amount'])
        rate = float(request.form['rate'])

        if amount <= 0 or rate <= 0:
            error = 'Por favor, introduce valores válidos.'
        else:
            result = amount * (rate / 100)

    return render_template_string("""
        <!DOCTYPE html>
        <html>
        <head>
            <title>Calculadora de IVA</title>
            <style>
                body {
                    background-color: #f2f2f2;
                    font-family: sans-serif;
                }
                form {
                    display: flex;
                    flex-direction: column;
                    width: 50%;
                    margin: 0 auto;
                }
                input[type="number"] {
                    padding: 10px;
                    border-radius: 5px;
                    border: 1px solid #ccc;
                }
                button {
                    padding: 10px;
                    border-radius: 5px;
                    border: 1px solid #ccc;
                    background-color: #008CBA;
                    color: #fff;
                }
                h2 {
                    text-align: center;
                }
                p {
                    text-align: center;
                }
            </style>
        </head>
        <body>
            <h2>Calculadora de IVA</h2>
            <form action="/" method="POST">
                <label for="amount">Importe:</label>
                <input type="number" name="amount" id="amount" required>
                <label for="rate">Tasa de IVA:</label>
                <input type="number" name="rate" id="rate" required>
                <button type="submit">Calcular</button>
            </form>
            {% if error %}
                <p style="color: red;">{{ error }}</p>
            {% endif %}
            {% if result %}
                <p>El IVA es: {{ result }}</p>
            {% endif %}
        </body>
        </html>
    """, error=error, result=result)

if __name__ == '__main__':
    app.run(debug=True)