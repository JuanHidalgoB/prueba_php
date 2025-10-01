# Prueba Técnica - Dev PHP

Aplicación CRUD de Empleados, desarrollado en PHP y MySQL
Con Validación en cliente (JS)
Se usan los 5 campos solicitados (Text, Textarea, Select, Radio, Checkbox)

## Requisitos
- PHP 7.4+ / 8.x (se incluye con XAMPP)
-MySQL (XAMPP, puerto 3306 (default)) En este caso la contraseña del root es "root", por defecto viene vacia, asi que se recomienda cambiar la contraseña en Database.php segun el entorno. Si viene con xampp por defecto cambiala por "".

-Apache (XAMPP)
-Git (para versionar)

#Instalación
1. Clonar o copiar este repositorio en la carpeta pública de XAMPP:
    - Windows -  C:\xampp\htdocs\prueba_php

2. Iniciar Apache y MySQL desde el panel de XAMPP

3. Crear la base de datos importando el schema:

    bash
    mysql -u root -P 3306 -p < sql\schema.sql