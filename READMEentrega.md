# Sistema de Gestión y Seguimiento de Solicitudes Ciudadanas

Prototipo para la **Oficialía de Partes del H. Ayuntamiento de Salina Cruz**, desarrollado para el **Disruptic Hackathon 2026** (Problemática #2).

La ciudadanía sigue entregando sus documentos en ventanilla. El personal municipal usa el sistema para registrar la solicitud, generar su folio y su acuse, digitalizar el expediente, turnarlo a las áreas responsables, darle seguimiento con un semáforo de plazos y atender las consultas de la ciudadanía.

## Flujo del sistema

```
Recepción física → Registro y folio → Acuse → Digitalización del expediente
→ Canalización a las áreas → Seguimiento y alertas → Respuesta municipal
→ Consulta ciudadana
```

## Funcionalidades

**Recepción y registro**
- Registro de la solicitud: fecha de recepción, asunto, tipo, dependencia de origen y descripción.
- Datos de la persona solicitante: nombre, teléfono, correo y colonia.
- Revisión inicial de los documentos (legibilidad y requisitos).
- Folio único automático con el formato `OP-AAAA-NNNNNN`.
- Acuse de recibo imprimible (Ctrl+P permite imprimir o guardar como PDF).
- Digitalización: el documento se adjunta al expediente electrónico (PDF, JPG o PNG, hasta 10 MB).
- Consulta por folio, vista y descarga de los documentos.

**Canalización y áreas responsables**
- Turnado a una o varias áreas, con aviso por correo y copia automática a las áreas configuradas como «recibe copia».
- Cada área ve únicamente las solicitudes turnadas a ella y registra su respuesta con evidencia.
- Observaciones, prórrogas de 15 días hábiles y cambios de estado.
- Historial de movimientos por folio.

**Seguimiento y portal ciudadano**
- Semáforo: verde (en tiempo), amarillo (por vencer), rojo (vencida) y azul (atendida).
- Panel con el resumen y las solicitudes que requieren atención.
- Portal público de consulta con folio y los últimos 4 dígitos del teléfono. No muestra datos personales.
- Descarga de respuestas y permisos autorizados.

**Alertas, plazos y reportes**
- Comando programado que revisa los plazos todos los días:
  - A los **15 días hábiles** sin respuesta: recordatorio al área.
  - A los **30 días hábiles** sin respuesta: aviso de apercibimiento con copia a Recursos Humanos (borrador sujeto a validación del Ayuntamiento).
- Reportes por periodo, área, tipo de asunto y estado, con tiempo promedio de atención.
- Exportación a CSV (se abre en Excel).
- Bitácora de todos los movimientos del sistema.

**Inteligencia artificial**
- Sugerencia de áreas, etiquetas y datos faltantes para una solicitud nueva. Siempre la revisa el personal.
- Asistente de consulta ciudadana que orienta sobre cómo consultar el trámite y qué significa cada estado.
- Si no hay clave de API o internet, la sugerencia usa palabras clave por área y el asistente responde con un texto fijo de orientación.

## Roles

| Rol | Qué puede hacer |
|---|---|
| `admin` | Todo lo de ventanilla y la consulta de la bitácora |
| `ventanilla` | Registrar solicitudes, adjuntar documentos, turnar, cambiar estados, autorizar prórrogas y ver reportes |
| `area` | Ver solo las solicitudes turnadas a su área y registrar su respuesta con evidencia |

## Tecnologías

- PHP 8.3 o superior y **Laravel 13**
- **MySQL 8** (motor InnoDB)
- Plantillas Blade y una sola hoja de estilos CSS (sin Node.js ni Vite)
- API de Claude (opcional) para las funciones de IA
- Scheduler de Laravel para las alertas

## Requisitos

- PHP 8.3 o superior
- Composer 2
- MySQL 8

## Instalación

```bash
# 1. Instalar dependencias
composer install

# 2. Crear el archivo de configuración y la clave de la aplicación
cp .env.example .env
php artisan key:generate
```

En Windows con PowerShell, use `Copy-Item .env.example .env` en lugar de `cp`.

Cree la base de datos en MySQL:

```sql
CREATE DATABASE oficialia_partes CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Configure el archivo `.env`:

```
APP_NAME="Oficialía de Partes"
APP_LOCALE=es
APP_FALLBACK_LOCALE=en
APP_TIMEZONE=America/Mexico_City
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=oficialia_partes
DB_USERNAME=root
DB_PASSWORD=

QUEUE_CONNECTION=sync
MAIL_MAILER=log

CORREO_RH=rh@salinacruz.test
ANTHROPIC_API_KEY=
ANTHROPIC_MODEL=claude-sonnet-5-5
```

Cree las tablas y cargue los datos de prueba:

```bash
php artisan migrate:fresh --seed
```

## Ejecución

```bash
php artisan serve          # servidor en http://127.0.0.1:8000
php artisan schedule:work  # (opcional) ejecuta las alertas programadas
```

- **Portal ciudadano:** http://127.0.0.1:8000
- **Acceso del personal:** http://127.0.0.1:8000/login

Para revisar los plazos manualmente, en cualquier momento:

```bash
php artisan solicitudes:revisar-plazos
```

## Cuentas de prueba

Todas usan la contraseña `12345678`. **Cámbiela antes de usar el sistema con datos reales.**

| Correo | Rol |
|---|---|
| `admin@salinacruz.test` | admin |
| `ventanilla@salinacruz.test` | ventanilla |
| Cuentas por área (por ejemplo `obras@salinacruz.test`) | area |

La lista completa de cuentas y áreas está en `database/seeders/UserSeeder.php` y `database/seeders/AreaSeeder.php`.

Los datos de prueba incluyen cinco solicitudes con distintos estados para que el semáforo muestre todos sus colores. Para probar el portal, consulte el folio de cualquier solicitud con los últimos 4 dígitos de su teléfono.

## Correos

Por omisión (`MAIL_MAILER=log`) los correos no se envían: se escriben en `storage/logs/laravel.log`. Para enviarlos, cambie las variables `MAIL_*` del `.env` por los datos de Mailtrap o del servidor de correo del Ayuntamiento y ejecute `php artisan config:clear`.

## Inteligencia artificial

Para activar las funciones de IA, escriba una clave de API de Anthropic en `ANTHROPIC_API_KEY`. Al usar la sugerencia de áreas, el asunto y la descripción de la solicitud se envían a la API: si no se autoriza compartir esa información, deje la clave vacía y el sistema funcionará con palabras clave.

## Estructura del proyecto

```
app/
├── Console/Commands/RevisarPlazos.php   Alertas de 15 y 30 días hábiles
├── Http/Controllers/                    Sesión, Portal, Panel, Solicitud, Turno, Documento, Reporte, Bitácora
├── Http/Middleware/Rol.php              Control de acceso por rol
├── Mail/AvisoMail.php                   Plantilla única de correos
├── Models/                              User, Area, Solicitud, Turno, Documento, Movimiento
├── Services/                            Avisos (correo) y Asistente (IA)
└── Support/DiasHabiles.php              Cálculo de días hábiles
database/
├── migrations/                          Tablas del sistema
└── seeders/                             Áreas, usuarios y solicitudes de prueba
resources/views/                         Pantallas del personal, portal ciudadano y correos
public/css/estilos.css                   Hoja de estilos
routes/web.php, routes/console.php       Rutas y tareas programadas
```

## Modelo de datos

| Tabla | Contenido |
|---|---|
| `users` | Personal municipal: nombre, correo, contraseña, rol y área |
| `areas` | Áreas municipales: nombre, correo, si recibe copia y palabras clave |
| `solicitudes` | Folio, fechas, asunto, persona solicitante, revisión inicial, estado, plazo y prórroga |
| `turnos` | Canalización de una solicitud a un área, con su estado y su respuesta |
| `documentos` | Archivos del expediente: solicitud, respuesta o permiso |
| `movimientos` | Historial y bitácora de cada folio |

## Reglas del negocio

- Plazo ordinario: **15 días hábiles** desde la recepción (lunes a viernes). Con prórroga: **30**.
- Los días inhábiles adicionales se definen en `App\Support\DiasHabiles::FESTIVOS`.
- Consulta ciudadana: folio y últimos 4 dígitos del teléfono registrado.
- Los archivos se guardan en un disco privado (`storage/app/private`) y solo se descargan con permiso.

Los plazos, el significado de la prórroga y el texto del apercibimiento son una interpretación del documento del reto y deben validarse con el Ayuntamiento.

## Alcance y limitaciones

El prototipo prioriza el flujo híbrido descrito en el reto. **No incluye:** integración con Llave MX, WhatsApp o SMS, firma electrónica, códigos QR, ni solicitudes en línea. Tampoco incluye una pantalla para crear usuarios (se agregan con `php artisan tinker` o con el seeder).

## Producción

- Use HTTPS y configure `APP_DEBUG=false`.
- Cambie las contraseñas de las cuentas de prueba.
- No suba el archivo `.env` a repositorios.
- Respalde la base de datos y la carpeta `storage/app/private`, donde están los expedientes.

## Créditos

Proyecto desarrollado para el **Disruptic Hackathon 2026** del Instituto Tecnológico de Salina Cruz, en colaboración con el H. Ayuntamiento de Salina Cruz.
