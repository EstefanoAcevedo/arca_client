# ARCA Web Services Client

Backend PHP para conectarse a los servicios de ARCA.

---

## Contenido

- `index.php` - Punto de entrada del backend.
- `wsaa-service.php` - Clase que implementa el servicio WSAA.
- `wsfev1-service.php` - Clase que implementa el servicio WSFEv1.

---

## Instalación

### Requisitos previos
- PHP >= 7.4
- Extensión `openssl` habilitada en PHP
- Extensión `soap` habilitada en PHP
- XAMPP o servidor similar (para entornos locales)
- `ghf.crt` Certificado de seguridad para poder acceder a los servicios de ARCA, debe generarse mediante ARCA.
- `ghf.key` Clave privada utilizada para crear el certificado.

### Pasos de la instalación

1. **Clonar el repositorio**
   
   ```bash
   git clone https://github.com/tu_usuario/wsaa_client.git
   cd wsaa_client
   ```
2. **Instalar `vlucas/phpdotenv` con Composer**
   
   ```bash
   composer require vlucas/phpdotenv
   ```
   
3. **Configurar variables de entorno**
   - Crea un archivo `.env` en la raíz del proyecto.
   - Dentro del archivo `.env`, define las rutas a `ghf.crt` y `ghf.key`.
   
   ```bash
   WSAA_CERT_PATH="tu/ruta/aquí/ghf.crt"
   WSAA_KEY_PATH="tu/ruta/aquí/ghf.key"
   ```
