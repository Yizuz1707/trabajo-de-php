# Publicar PULSO en Internet (gratis, con InfinityFree)

Tu proyecto necesita **PHP + MySQL**, por eso GitHub Pages no sirve. InfinityFree da PHP 8.4, MySQL/MariaDB, SSL y subdominio gratis, sin tarjeta de crédito.

> Ya dejé preparado `publicar.zip` en esta carpeta con **solo los archivos que debe tener el servidor**. Incluye el `.htaccess` raíz, los de `config/` y `models/`, y `config/produccion.php.example`. No incluye `.git`, `.vscode`, `deploy/`, los archivos `.sql`, `verificar_conexion.php`, esta guía ni tus credenciales.

---

## 1. Crear la cuenta

1. Entra a https://www.infinityfree.com y haz clic en **Register** (solo correo, sin tarjeta).
2. Confirma el correo y entra al panel (**VistaPanel**).
3. Crea un hosting account y elige un subdominio gratis, por ejemplo `pulso-tunombre.rf.gd`.
4. Anota ese subdominio: será la dirección pública de tu web.
5. La carpeta pública se llama **`htdocs`** (todo lo que subas ahí se verá en internet).
6. **Activa el SSL antes de subir los archivos:** en VistaPanel busca **SSL/TLS** (o "Free SSL Certificates"), solicita el certificado para tu subdominio y espera a que `https://TU_SUBDOMINIO.rf.gd/` funcione. El proyecto fuerza HTTPS, así que si subes los archivos antes, la web redirigirá a una dirección que todavía no tiene certificado.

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

### Crear tu administrador

Los SQL de `deploy/sql/` **no crean usuarios con contraseñas conocidas**. Crea el tuyo antes de publicar:

1. En tu PC, abre una consola en la carpeta del proyecto y ejecuta:

   ```powershell
   C:\xampp\php\php.exe deploy\generar_hash.php
   ```

2. Escribe tu nombre, tu correo y una contraseña de **mínimo 8 caracteres**.
3. El script muestra un `INSERT INTO usuarios ...` con la contraseña ya cifrada (bcrypt). **Cópialo**.
4. En phpMyAdmin, selecciona tu base de datos → pestaña **SQL** → pega el SQL → **Go**.
5. Guarda esa contraseña en un lugar seguro. Ese será tu usuario administrador.

> `deploy/generar_hash.php` es solo para tu PC: no se incluye en `publicar.zip` y la carpeta `deploy/` está bloqueada en el servidor.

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
2. Prueba el login con el correo y la contraseña del administrador que creaste en el paso 3.
3. Abre `https://TU_SUBDOMINIO.rf.gd/verificar_conexion.php`: debe decir **OK**.
4. **Borra `verificar_conexion.php` del servidor** después de comprobarlo.
5. Comprueba que `http://TU_SUBDOMINIO.rf.gd/` te redirige solo a `https://`. El SSL debe estar activo desde el paso 1.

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
| Redirige a `https://` y no carga | El SSL aún no está activo. Espera a que el panel lo emita, o quita temporalmente el bloque `# 7)` de `.htaccess`. |

## Seguridad

- No uses usuarios de prueba en producción. Si importaste `database.sql` en local, cambia esas contraseñas o borra esos usuarios.
- Para crear o cambiar un administrador usa `deploy/generar_hash.php` (nunca escribas contraseñas en claro en el SQL).
- Nunca subas `config/produccion.php` a GitHub.
- Guarda una copia local de la base de datos: los hosting gratuitos no garantizan backups.
