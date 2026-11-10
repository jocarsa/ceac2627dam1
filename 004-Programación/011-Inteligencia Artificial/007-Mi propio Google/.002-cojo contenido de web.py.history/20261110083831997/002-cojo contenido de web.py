import requests

url = "https://jocarsa.com"

response = requests.get(url, timeout=10)

print(response.text)