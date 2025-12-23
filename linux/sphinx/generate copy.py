import requests
import json

url = "http://api.rpx.co.id/api_beta/token"
auth_user = "demo"
auth_pass = "demo"
headers = {"Content-Type": "application/x-www-form-urlencoded"}
data = {"grant_type": "client_credential"}

# Kirim request ke API
try:
    response = requests.post(url, auth=(auth_user, auth_pass), headers=headers, data=data)
    response.raise_for_status()
    result = response.json()
except Exception as e:
    result = {"error": f"Gagal ambil data dari API: {str(e)}"}

# Format response JSON jadi block code
json_str = json.dumps(result, indent=4)
json_block = "    " + json_str.replace("\n", "\n    ")

# Contoh curl
curl_example = f"""curl -X POST {url} \\
  -u {auth_user}:{auth_pass} \\
  -H "Content-Type: application/x-www-form-urlencoded" \\
  -d "grant_type=client_credential"
"""

# Contoh PHP
php_example = f"""<?php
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

# Contoh Python
python_example = f"""import requests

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

# Gabungkan semua isi RST
rst_content = f"""Token Response API
=======================

Response
--------

.. code-block:: json

{json_block}


Contoh: Curl
------------

.. code-block:: bash

    {curl_example.replace('\n', '\n    ')}


Contoh: PHP
-----------

.. code-block:: php

    {php_example.replace('\n', '\n    ')}


Contoh: Python
--------------

.. code-block:: python

    {python_example.replace('\n', '\n    ')}
"""

# Simpan ke file RST
with open("source/token_response.rst", "w", encoding="utf-8") as f:
    f.write(rst_content)

print("✅ Berhasil: Dokumentasi token_response.rst dibuat.")
