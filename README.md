# Cloud SF — EFT CCY0010

Aplicación académica de registro de mensajes en una arquitectura de tres capas de AWS. Usa Apache y PHP en Amazon Linux 2023, Amazon RDS MySQL para persistencia y Amazon S3 para CSS y logo.

## Estructura
- `app/index.php`: formulario, listado, conexión MySQL y datos de la instancia.
- `app/health.php`: comprobación HTTP independiente de la base de datos.
- `static/`: archivos públicos para el bucket S3.
- `scripts/user-data.sh`: inicialización de EC2, con valores de ejemplo sin credenciales reales.

## Despliegue
1. Crear RDS MySQL en subredes privadas, con base inicial `appdb`, puerto 3306 y acceso desde el SG web.
2. Cargar `static/` en S3 y permitir únicamente `s3:GetObject` sobre ese prefijo si se usa acceso público.
3. En la plantilla de lanzamiento Amazon Linux 2023, pegar el script de inicialización y sustituir los valores de ejemplo solo en la consola de AWS. No publicar contraseñas en el repositorio. En producción utilizar Secrets Manager o un mecanismo equivalente y un usuario de aplicación de privilegios limitados.
4. Crear Target Group HTTP 80 con ruta `/health.php`, ALB público y ASG en las dos subredes públicas.
5. Abrir el DNS del ALB por HTTP; guardar un mensaje ficticio y verificar que aparece tras recargar y desde ambas instancias.

La aplicación es una demostración académica, sin autenticación ni control de abuso. No registrar datos personales. La disponibilidad Multi-AZ y el escalado deben verificarse en la cuenta de laboratorio. No se incluyen secretos ni se presume que los recursos ya estén desplegados.
