Dokumentasi Endpoint Otomatis
=============================

Berikut adalah hasil dokumentasi yang dibuat secara otomatis dari beberapa endpoint API.

.. contents::
   :depth: 1
   :local:
   :backlinks: none


Token Endpoint
==============

**URL:** ``http://api.rpx.co.id/api_beta/token``

Response JSON
-------------

.. code-block:: json

    {
        "err": false,
        "msg": " Request Processed",
        "data": {
            "token": "Bearer eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpZCI6OCwidXNlciI6ImRlbW8iLCJzZXJ2ZXJfbG9jIjoiMCIsImlhdCI6MTc2MDA4NDUyMCwiZXhwIjoxNzYwMDg2MzIwfQ.ByRVkLj3j3_FmlJEPs_YFMDpzJ6auixjri3mXZmpD0s",
            "expired": 1800
        },
        "status_code": 200
    }


Contoh Curl
-----------

.. code-block:: bash

    curl -X POST http://api.rpx.co.id/api_beta/token \
      -u demo:demo \
      -H "Content-Type: application/x-www-form-urlencoded" \
      -d "grant_type=client_credential"
    


Contoh PHP
----------

.. code-block:: php

    <?php
    $curl = curl_init();
    curl_setopt_array($curl, [
        CURLOPT_URL => "http://api.rpx.co.id/api_beta/token",
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_USERPWD => "demo:demo",
        CURLOPT_POSTFIELDS => "grant_type=client_credential",
        CURLOPT_HTTPHEADER => ["Content-Type: application/x-www-form-urlencoded"]
    ]);
    $response = curl_exec($curl);
    curl_close($curl);
    echo $response;
    ?>


Contoh Python
-------------

.. code-block:: python

    import requests
    
    url = "http://api.rpx.co.id/api_beta/token"
    auth = ("demo", "demo")
    headers = {
        "Content-Type": "application/x-www-form-urlencoded"
    }
    data = {
        "grant_type": "client_credential"
    }
    
    response = requests.post(url, auth=auth, headers=headers, data=data)
    print(response.json())
    



Php Endpoint
============

**URL:** ``https://beeceptor.com/console/php``

Response JSON
-------------

.. code-block:: json

    {
        "error": "401 Client Error: Unauthorized for url: https://beeceptor.com/console/php"
    }


Contoh Curl
-----------

.. code-block:: bash

    curl -X POST https://beeceptor.com/console/php \
      -u demo:demo \
      -H "Content-Type: application/x-www-form-urlencoded" \
      -d "grant_type=client_credential"
    


Contoh PHP
----------

.. code-block:: php

    <?php
    $curl = curl_init();
    curl_setopt_array($curl, [
        CURLOPT_URL => "https://beeceptor.com/console/php",
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_USERPWD => "demo:demo",
        CURLOPT_POSTFIELDS => "grant_type=client_credential",
        CURLOPT_HTTPHEADER => ["Content-Type: application/x-www-form-urlencoded"]
    ]);
    $response = curl_exec($curl);
    curl_close($curl);
    echo $response;
    ?>


Contoh Python
-------------

.. code-block:: python

    import requests
    
    url = "https://beeceptor.com/console/php"
    auth = ("demo", "demo")
    headers = {
        "Content-Type": "application/x-www-form-urlencoded"
    }
    data = {
        "grant_type": "client_credential"
    }
    
    response = requests.post(url, auth=auth, headers=headers, data=data)
    print(response.json())
    



Python Endpoint
===============

**URL:** ``https://beeceptor.com/console/python``

Response JSON
-------------

.. code-block:: json

    {
        "error": "401 Client Error: Unauthorized for url: https://beeceptor.com/console/python"
    }


Contoh Curl
-----------

.. code-block:: bash

    curl -X POST https://beeceptor.com/console/python \
      -u demo:demo \
      -H "Content-Type: application/x-www-form-urlencoded" \
      -d "grant_type=client_credential"
    


Contoh PHP
----------

.. code-block:: php

    <?php
    $curl = curl_init();
    curl_setopt_array($curl, [
        CURLOPT_URL => "https://beeceptor.com/console/python",
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_USERPWD => "demo:demo",
        CURLOPT_POSTFIELDS => "grant_type=client_credential",
        CURLOPT_HTTPHEADER => ["Content-Type: application/x-www-form-urlencoded"]
    ]);
    $response = curl_exec($curl);
    curl_close($curl);
    echo $response;
    ?>


Contoh Python
-------------

.. code-block:: python

    import requests
    
    url = "https://beeceptor.com/console/python"
    auth = ("demo", "demo")
    headers = {
        "Content-Type": "application/x-www-form-urlencoded"
    }
    data = {
        "grant_type": "client_credential"
    }
    
    response = requests.post(url, auth=auth, headers=headers, data=data)
    print(response.json())
    


