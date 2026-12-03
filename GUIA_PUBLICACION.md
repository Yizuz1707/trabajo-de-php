# Publicar PULSO en Internet (gratis, con InfinityFree)

Tu proyecto necesita **PHP + MySQL**, por eso GitHub Pages no sirve. InfinityFree da PHP 8.4, MySQL/MariaDB, SSL y subdominio gratis, sin tarjeta de crédito.

> Ya dejé preparado `publicar.zip` en esta carpeta con **solo los archivos que debe tener el servidor**. No incluye `.git`, `.vscode` ni tus credenciales.

---

## 1. Crear la cuenta

1. Entra a https://www.infinityfree.com y haz clic en **Register** (solo correo, sin tarjeta).
2. Confirma el correo y entra al panel (**VistaPanel**).
3. Crea un hosting account y elige un subdominio gratis, por ejemplo `pulso-tunombre.rf.gd`.
4. Anota ese subdominio: será la dirección pública de tu web.
5. La carpeta pública se llama **`htdocs`** (todo lo que subas ahí se verá en internet).

## 2. Crear la base de datos

En VistaPanel entra a **MySQL Databases** (o "Bases de datos MySQL") y crea una base de datos. Anota estos 4 datos:

| Dato | Ejemplo |
|---|---|
| MySQL Hostname | `sqlXXX.infinityfree.com` |
| Database name | `if0_XXXXXXX_pulso` |
| Username | `if0_XXXXXXX` |
| Password | la que elegiste |

## 3. Importar las tablas

1. En el panel abre **phpMyAdmin**.
2. Selecciona la base de datos que creaste (arriba, en la lista de bases).
3. Pestaña **Import** → elegir archivo → selecciona `deploy/sql/01_base.sql` de tu PC → **Import**.
4. Repite con `deploy/sql/02_revista.sql`.
5. Importa también `deploy/sql/03_cuenta_cliente.sql` para activar favoritos, historias guardadas y preferencias.

> Usa los SQL de `deploy/sql/`, no los originales: los originales intentan crear la base de datos y el hosting no te da permiso para eso.

## 4. Subir los archivos

**Opción fácil (sin instalar nada):**
1. En VistaPanel abre **File Manager** y entra a la carpeta `htdocs`.
2. Clic en **Upload** y selecciona `publicar.zip` (está en la carpeta del proyecto).
3. Cuando termine, clic derecho sobre `publicar.zip` → **Extract** → extrae directamente en `htdocs`.
4. Comprueba que quede `htdocs/index.php`.

**Opción FTP (si prefieres):**
- Host: `ftpupload.net`
- Usuario y contraseña: los de tu cuenta de hosting.

## 5. Configurar la conexión

1. En File Manager, entra a `htdocs/config`.
2. Copia el archivo `produccion.php.example` y renómbralo **`produccion.php`** (o crea uno nuevo con ese nombre).
3. Edítalo y rellena con los datos del paso 2:

```php
<?php
return [
    'host'     => 'sqlXXX.infinityfree.com',
    'port'     => '3306',
    'dbname'   => 'if0_XXXXXXX_pulso',
    'usuario'  => 'if0_XXXXXXX',
    'password' => 'TU_CONTRASEÑA',
    'charset'  => 'utf8mb4',
];
```

4. Guarda. Este archivo **no se sube a GitHub** (está en `.gitignore`), así que tus contraseñas quedan solo en el servidor.

## 6. Probar

1. Abre `https://TU_SUBDOMINIO.rf.gd/`. Debe cargar la revista PULSO.
2. Prueba el login: `admin@test.com` / `admin123`.
3. Abre `https://TU_SUBDOMINIO.rf.gd/verificar_conexion.php`: debe decir **OK**.
4. **Borra `verificar_conexion.php` del servidor** después de comprobarlo.
5. En el panel activa el **SSL gratuito** para que la web use `https://` (puede tardar unas horas).

---

## Problemas comunes

| Síntoma | Solución |
|---|---|
| Página en blanco | `index.php` debe estar directamente en `htdocs`, no dentro de otra carpeta. |
| Error 500 | Revisa `config/produccion.php`: host, base de datos, usuario y contraseña. |
| "No se pudo conectar con la base de datos" | El `host` debe ser el **MySQL Hostname** del panel, no `localhost`. |
| Error al importar SQL por `CREATE DATABASE` | Usa los archivos de `deploy/sql/`. |
| La web se apaga sola | InfinityFree suspende sitios con menos de 5 visitas en 30 días; visítala de vez en cuando. |
| Demasiadas visitas | Límite de 50.000 peticiones al día (archivos incluidos). |

## Seguridad

- Cambia las contraseñas de prueba (`admin123`) en la tabla `usuarios` usando un hash de `password_hash()`.
- Nunca subas `config/produccion.php` a GitHub.
- Guarda una copia local de la base de datos: los hosting gratuitos no garantizan backups.
