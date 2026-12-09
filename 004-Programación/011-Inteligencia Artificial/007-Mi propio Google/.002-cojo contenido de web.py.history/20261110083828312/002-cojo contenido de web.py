import requests

url = "https://example.com"

response = requests.get(url, timeout=10)

print(response.text)