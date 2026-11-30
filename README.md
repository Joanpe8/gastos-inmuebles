# API de gastos deducibles de inmuebles

API REST desarrollada con Laravel y PHP para gestionar los gastos deducibles de inmuebles situados en España.

El proyecto está orientado a propietarios no residentes que necesitan registrar los gastos de sus inmuebles y consultar sus importes anuales.

## Tecnologías utilizadas

- PHP 8.5.
- Laravel 13.
- SQLite.
- PHPUnit.

## Funcionalidades

La API permite:

- Dar de alta inmuebles.
- Registrar gastos asociados a cada inmueble.
- Consultar el resumen anual de gastos de un inmueble.
- Obtener los gastos del año solicitado, los totales por categoría y el total general.

## Instalación y ejecución


### 1. Clonar el repositorio

```bash
git clone https://github.com/Joanpe8/gastos-inmuebles
cd gastos-inmuebles
```

### 2. Instalar dependencias

```bash
composer install
```

### 3. Configurar el entorno

```bash
copy .env.example .env
php artisan key:generate
```

### 4. Configurar la base de datos

El proyecto utiliza SQLite.

New-Item database/database.sqlite -ItemType File

Asegurarse que existe el archivo `database/database.sqlite` y de que el archivo `.env` contiene:

```env
DB_CONNECTION=sqlite
```

### 5. Ejecutar las migraciones

```bash
php artisan migrate
```

### 6. Iniciar el servidor

```bash
php artisan serve
```

La API estará disponible en:

`http://127.0.0.1:8000`

## Endpoints

### 1. Crear un inmueble

**POST** `/api/properties`

Ejemplo de petición:

```json
{
    "cadastral_reference": "12345678901234567890",
    "address": "Calle Mayor 10, Madrid"
}
```

Respuesta: `201 Created`.

La referencia catastral debe tener exactamente 20 caracteres alfanuméricos y ser única. La dirección es obligatoria y admite un máximo de 255 caracteres.

### 2. Registrar un gasto

**POST** `/api/properties/{property}/expenses`

Ejemplo de petición:

```json
{
    "category": "IBI",
    "amount": 350.50,
    "date": "2026-06-15",
    "description": "Pago anual del IBI"
}
```

Respuesta: `201 Created`.

El gasto debe pertenecer a un inmueble existente. Las categorías permitidas son:

- IBI
- comunidad
- seguro
- reparaciones
- suministros
- intereses de hipoteca

El importe debe ser mayor que cero y tener como máximo dos decimales. La fecha no puede ser futura y la descripción es opcional, con un máximo de 255 caracteres.

### 3. Consultar el resumen anual

**GET** `/api/properties/{property}/expenses/summary?year=2026`

Ejemplo de respuesta:

```json
{
    "data": {
        "property_id": 1,
        "year": 2026,
        "expenses": [],
        "totals_by_category": {
            "IBI": 350.5
        },
        "total": 350.5
    }
}
```

La respuesta incluye los gastos del año solicitado, el total agrupado por categoría y el importe total.

## Códigos de respuesta

- `200 OK`: consulta realizada correctamente.
- `201 Created`: recurso creado correctamente.
- `404 Not Found`: inmueble inexistente.
- `422 Unprocessable Entity`: error de validación de los datos enviados.

## Tests

El proyecto incluye tests automatizados con PHPUnit para comprobar los tres casos de uso, tanto los escenarios correctos como los errores de validación.

Para ejecutar todos los tests:

```bash
php artisan test
```

## Decisiones técnicas

- **Laravel y Eloquent:** se utilizan para gestionar la API y la persistencia de datos.
- **Form Requests:** centralizan las validaciones de las peticiones.
- **Commands y Handlers:** separan las operaciones de creación de la lógica de los controladores.
- **SQLite:** se ha elegido por su sencillez y porque no requiere configurar un servidor de base de datos adicional.
- **Feature Tests:** permiten comprobar las peticiones HTTP, las respuestas y la persistencia en base de datos.

---

**## Posibles mejoras futuras**

- **Autenticación y autorización:** incorporar un sistema de usuarios para que cada propietario pueda gestionar exclusivamente sus propios inmuebles y gastos.
- **Gestión de documentación justificativa:** permitir adjuntar facturas y justificantes a los gastos registrados, facilitando su posterior revisión y justificación fiscal.
- **Ampliación de los informes fiscales:** generar informes anuales exportables con el desglose de gastos por categoría, facilitando la preparación de las obligaciones fiscales de los propietarios no residentes.
- **Validación de criterios fiscales:** incorporar reglas de negocio que permitan comprobar la deducibilidad de los gastos según la normativa fiscal española aplicable.
- **Documentación de la API:** integrar OpenAPI/Swagger para facilitar la consulta y utilización de los endpoints.
- **Escalabilidad y rendimiento:** incorporar paginación, filtros y optimización de consultas para gestionar un mayor volumen de inmuebles y gastos.

Prueba técnica Backend Junior · PHP / Laravel
