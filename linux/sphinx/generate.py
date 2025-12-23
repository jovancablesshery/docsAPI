import requests
import json
import os

# Daftar endpoint yang ingin didokumentasi
endpoints = {
    "token": "http://api.rpx.co.id/api_beta/token",
    "php": "https://beeceptor.com/console/php",
    "python": "https://beeceptor.com/console/python"
}

auth_user = "demo"
auth_pass = "demo"
headers = {"Content-Type": "application/x-www-form-urlencoded"}
data = {"grant_type": "client_credential"}

output_file = "source/index2.rst"

# Awal isi index2.rst
content = """Dokumentasi Endpoint Otomatis
=============================

Berikut adalah hasil dokumentasi yang dibuat secara otomatis dari beberapa endpoint API.

.. contents::
   :depth: 1
   :local:
   :backlinks: none

"""

def generate_examples(name, url):
    curl = f"""curl -X POST {url} \\
  -u {auth_user}:{auth_pass} \\
  -H "Content-Type: application/x-www-form-urlencoded" \\
  -d "grant_type=client_credential"
"""

    php = f"""<?php
$curl = curl_init();
curl_setopt_array($curl, [
    CURLOPT_URL => "{url}",
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_USERPWD => "{auth_user}:{auth_pass}",
    CURLOPT_POSTFIELDS => "grant_type=client_credential",
    CURLOPT_HTTPHEADER => ["Content-Type: application/x-www-form-urlencoded"]
]);
$response = curl_exec($curl);
curl_close($curl);
echo $response;
?>"""

    py = f"""import requests

url = "{url}"
auth = ("{auth_user}", "{auth_pass}")
headers = {{
    "Content-Type": "application/x-www-form-urlencoded"
}}
data = {{
    "grant_type": "client_credential"
}}

response = requests.post(url, auth=auth, headers=headers, data=data)
print(response.json())
"""
    return curl, php, py

# Generate dokumentasi tiap endpoint
for name, url in endpoints.items():
    print(f"📄 Membuat dokumentasi untuk endpoint: {name}")

    try:
        res = requests.post(url, auth=(auth_user, auth_pass), headers=headers, data=data)
        res.raise_for_status()
        result = res.json()
    except Exception as e:
        result = {"error": str(e)}

    json_str = json.dumps(result, indent=4)
    json_block = "    " + json_str.replace("\n", "\n    ")

    curl_code, php_code, py_code = generate_examples(name, url)

    section = f"""\n{name.title()} Endpoint
{'=' * (len(name) + 9)}

**URL:** ``{url}``

Response JSON
-------------

.. code-block:: json

{json_block}


Contoh Curl
-----------

.. code-block:: bash

    {curl_code.replace('\n', '\n    ')}


Contoh PHP
----------

.. code-block:: php

    {php_code.replace('\n', '\n    ')}


Contoh Python
-------------

.. code-block:: python

    {py_code.replace('\n', '\n    ')}


"""

    content += section

# Tulis semua hasil ke dalam index2.rst
with open(output_file, "w", encoding="utf-8") as f:
    f.write(content)

print("✅ Semua dokumentasi endpoint berhasil digabung ke dalam source/index2.rst.")
