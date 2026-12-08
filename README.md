# ☁️ Cloud SF — Evaluación Final Transversal

## Información académica

| Campo | Información |
|---|---|
| Estudiante | Suimey Flores |
| Institución | Duoc UC |
| Asignatura | Soluciones Cloud |
| Código | CCY0010 |
| Sección | 003D |
| Docente | Sandra Henriquez |
| Evaluación | Evaluación Final Transversal |
| Fecha | Diciembre 2026 |

## Introducción

Cloud SF es un proyecto académico desarrollado individualmente para la Evaluación Final Transversal de la asignatura Soluciones Cloud.

El proyecto consiste en la implementación de un sitio web de registro de mensajes mediante una arquitectura de tres capas en AWS Academy Learner Lab, considerando criterios de seguridad, alta disponibilidad, escalabilidad y optimización de recursos.

## Objetivo del proyecto

Diseñar e implementar una solución web funcional en la nube, aplicando los conocimientos adquiridos durante la asignatura y utilizando los principales servicios de AWS.

## Servicios utilizados

| Servicio | Función |
|---|---|
| Amazon VPC | Segmentación y aislamiento de la red |
| Amazon EC2 | Servidores web Apache y PHP |
| Application Load Balancer | Distribución del tráfico |
| Auto Scaling | Escalabilidad automática |
| Amazon RDS Multi-AZ | Almacenamiento y disponibilidad de datos |
| Amazon S3 | Almacenamiento de recursos estáticos |
| Amazon EBS | Almacenamiento de las instancias |
| Security Groups | Control de acceso a los recursos |
| Amazon CloudWatch | Supervisión de métricas |
adémica de registro de mensajes en una arquitectura de tres capas de AWS. Usa Apache y PHP en Amazon Linux 2023, Amazon RDS MySQL para persistencia y Amazon S3 para CSS y logo.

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
## Diagrama de arquitectura

La solución Cloud SF utiliza una arquitectura de tres capas en AWS, distribuida en dos zonas de disponibilidad para garantizar una mayor disponibilidad, seguridad y escalabilidad.

El diagrama representa los servicios implementados: VPC, EC2, Application Load Balancer, Auto Scaling, RDS Multi-AZ y S3.

[Abrir diagrama en Draw.io](https://app.diagrams.net/#Uhttps%3A%2F%2Fraw.githubusercontent.com%2Fsuiflores-bot%2Faws-arquitectura-sf%2Fmain%2FDiagrama_Arquitectura_SF.drawio)

[Ver archivo editable en GitHub](./Diagrama_Arquitectura_SF.drawio)

![Diagrama de arquitectura AWS](./Diagrama_Arquitectura_SF.drawio.png)

