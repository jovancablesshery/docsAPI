jovanca
=======

.. http:get:: jovanca

   **Authorization:** Membutuhkan ``Basic-auth``.

   **Parameters:**

   :param token: ini menjelaskan bahasa token yang digunakan (contoh: JSON)

   **Request Body:**

   .. code-block:: json
      :linenos:

      {
          "username": "jovanca_sinaga",
          "email": "jovanca.s@example.com",
          "password": "PasswordSangatRahasia123!",
          "full_name": "Jovanca Blesshery Sinaga",
          "phone_number": "081234567890"
      }

**Contoh curl:**

.. code-block:: bash

   curl -X GET "jovanca" -d '{
    "username": "jovanca_sinaga",
    "email": "jovanca.s@example.com",
    "password": "PasswordSangatRahasia123!",
    "full_name": "Jovanca Blesshery Sinaga",
    "phone_number": "081234567890"
}'

