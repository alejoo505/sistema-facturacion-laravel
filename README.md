# 🧾 Sistema de Facturación e Inventario

**Trabajo_Final_ServicioWeb**

Sistema web desarrollado con **Laravel 9 y PHP**, orientado a la gestión de clientes, proveedores, artículos, facturación, devoluciones y control de inventario de una empresa comercial.

---

## 1. Introducción

El Sistema de Facturación e Inventario es una aplicación web que permite centralizar y organizar las operaciones comerciales de una empresa.

Su propósito es facilitar la administración de clientes, proveedores y artículos, así como gestionar las ventas, facturas, devoluciones y existencias del inventario.

El sistema está desarrollado utilizando el patrón de arquitectura **Modelo–Vista–Controlador (MVC)** de Laravel, permitiendo separar la lógica del negocio, el acceso a los datos y la presentación de la información.

## 2. Objetivos

### Objetivo general

Desarrollar un sistema web para la gestión de facturación e inventario de una empresa comercial, integrando clientes, proveedores, artículos y movimientos de venta y devolución.

### Objetivos específicos

- Registrar y administrar clientes y proveedores.
- Gestionar artículos, precios y existencias.
- Generar facturas asociadas a clientes y formas de pago.
- Calcular automáticamente los importes de las ventas.
- Descontar las existencias al realizar una venta.
- Registrar devoluciones de productos.
- Actualizar el inventario después de una devolución.
- Mostrar indicadores generales mediante un panel de consultas.

## 3. Tecnologías utilizadas

| Tecnología | Descripción |
|---|---|
| PHP 8.0.2 o superior | Lenguaje de programación del servidor |
| Laravel 9 | Framework principal |
| Blade | Motor de plantillas |
| Composer | Administrador de dependencias PHP |
| Vite | Herramienta de compilación del frontend |
| JavaScript | Funcionalidades del lado del cliente |
| Axios | Cliente HTTP |
| Lodash | Biblioteca de utilidades JavaScript |

## 4. Arquitectura del sistema

El proyecto utiliza el patrón **Modelo–Vista–Controlador (MVC)**.

Sus principales componentes son:

- **Modelos:** representan las entidades del sistema y permiten interactuar con la base de datos.
- **Vistas:** desarrolladas con Blade, muestran formularios, listados y resultados.
- **Controladores:** reciben solicitudes, validan información y ejecutan las operaciones correspondientes.
- **Rutas:** definidas en `routes/web.php`, conectan las solicitudes con los controladores.

### Flujo de funcionamiento

```text
Navegador
    |
    v
Rutas (web.php)
    |
    v
Controladores
    |
    v
Modelos Eloquent
    |
    v
Base de datos
    |
    v
Vistas Blade
    |
    v
Respuesta al usuario
```

### Organización orientada a objetos

Laravel utiliza clases para organizar las responsabilidades del sistema. Por ejemplo, cada controlador representa una clase encargada de gestionar un módulo.

De manera ilustrativa, la herencia en PHP puede utilizarse para compartir funcionalidades entre clases:

```php
abstract class ControladorBase
{
    public function mensaje()
    {
        return "Operación del sistema";
    }
}

class ClienteController extends ControladorBase
{
    public function index()
    {
        return "Listado de clientes";
    }
}

class ProveedorController extends ControladorBase
{
    public function index()
    {
        return "Listado de proveedores";
    }
}
```

*Este código es un ejemplo conceptual de programación orientada a objetos y no representa una clase adicional implementada en el repositorio.*

## 5. Módulos del sistema

### 5.1. Clientes

Permite consultar y registrar clientes.

Características:
- Registro de datos personales.
- Validación de documentos únicos.
- Asociación con tipos de documento y ciudades.
- Búsqueda por documento, nombres y apellidos.

### 5.2. Proveedores

Permite administrar la información de los proveedores.

Características:
- Registro de proveedores.
- Validación de documentos únicos.
- Asociación con tipos de documento y ciudades.
- Administración de información comercial, dirección y teléfono.

### 5.3. Artículos e inventario

Permite administrar el catálogo de productos y sus existencias.

Características:
- Registro de artículos.
- Asociación con tipos de artículos y proveedores.
- Administración de precios de compra y venta.
- Control de existencias.
- Incremento de stock mediante ingresos.

### 5.4. Facturación

Permite registrar las ventas realizadas.

Características:
- Selección de clientes.
- Selección de formas de pago.
- Selección de artículos disponibles.
- Generación de correlativos con formato `FAC-00001`.
- Cálculo automático del subtotal, IVA y total.
- Descuento automático del inventario.

El cálculo implementado utiliza un IVA del 18 % sobre el subtotal.

### 5.5. Devoluciones

Permite registrar devoluciones asociadas a artículos de una factura.

Características:
- Consulta de devoluciones.
- Validación de artículos pertenecientes a una factura.
- Control de cantidades previamente devueltas.
- Prevención de devoluciones superiores a las cantidades facturadas.
- Reingreso automático de productos al inventario.

### 5.6. Consultas

Presenta información general del funcionamiento del sistema.

Indicadores disponibles:
- Total de ventas.
- Total de IVA.
- Cantidad de clientes.
- Cantidad de proveedores.
- Artículos con stock crítico (cinco unidades o menos).
- Facturas filtradas por fecha.

## 6. Modelo de datos

La base de datos está organizada en diez tablas principales.

| Tabla | Función |
|---|---|
| `tipo_de_documento` | Catálogo de documentos |
| `ciudad` | Catálogo de ciudades |
| `tipo_articulo` | Clasificación de artículos |
| `forma_de_pago` | Catálogo de formas de pago |
| `cliente` | Información de clientes |
| `proveedor` | Información de proveedores |
| `articulo` | Productos, precios y existencias |
| `factura` | Cabecera de las ventas |
| `detalle_factura` | Artículos y cantidades vendidos |
| `devolucion` | Devoluciones vinculadas a facturas |

### Relaciones principales

- Un tipo de documento puede estar relacionado con clientes y proveedores.
- Una ciudad puede estar relacionada con clientes y proveedores.
- Un proveedor puede tener varios artículos.
- Un tipo de artículo puede clasificar varios artículos.
- Un cliente puede tener varias facturas.
- Una forma de pago puede estar asociada a varias facturas.
- Una factura puede contener varios detalles.
- Un artículo puede aparecer en diferentes detalles de factura.
- Una devolución referencia el detalle de una factura.

## 7. Reglas de negocio

El sistema implementa las siguientes reglas:

1. Los documentos de clientes y proveedores deben ser únicos.
2. Las referencias a catálogos deben existir antes de registrar información.
3. El stock inicial no puede ser negativo.
4. Las cantidades ingresadas al inventario deben ser positivas.
5. Una factura requiere un cliente, una forma de pago y al menos un artículo válido.
6. No se permite vender cantidades superiores al stock disponible.
7. El registro de facturas y detalles utiliza transacciones de base de datos.
8. El inventario disminuye al completar una venta.
9. Las devoluciones deben corresponder a artículos de una factura existente.
10. Las cantidades devueltas no pueden superar las cantidades facturadas.
11. El inventario aumenta cuando se registra correctamente una devolución.

## 8. Integridad y consistencia de datos

Para mantener la consistencia de las operaciones comerciales, el sistema utiliza transacciones mediante `DB::transaction`.

En el proceso de facturación también se utiliza `lockForUpdate` para comprobar la disponibilidad de los artículos antes de confirmar una venta.

Estas medidas ayudan a evitar inconsistencias durante las operaciones de facturación y devolución.

## 9. Instalación y ejecución

### Requisitos previos

- PHP 8.0.2 o superior.
- Composer.
- Node.js y npm.
- Laravel 9.
- Un sistema gestor de base de datos compatible con la configuración del proyecto.

### Paso 1. Clonar el repositorio

```bash
git clone https://github.com/alejoo505/Trabajo_Final_ServicioWeb.git
```

### Paso 2. Ingresar al proyecto

```bash
cd Trabajo_Final_ServicioWeb
```

### Paso 3. Instalar dependencias PHP

```bash
composer install
```

### Paso 4. Configurar el archivo de entorno

```bash
cp .env.example .env
```

Configurar las credenciales y los datos de conexión de la base de datos en el archivo `.env`.

### Paso 5. Generar la clave de aplicación

```bash
php artisan key:generate
```

### Paso 6. Ejecutar las migraciones

```bash
php artisan migrate
```

### Paso 7. Instalar dependencias del frontend

```bash
npm install
```

### Paso 8. Compilar los recursos

```bash
npm run build
```

### Paso 9. Ejecutar el servidor

```bash
php artisan serve
```

Abrir en el navegador:

```text
http://127.0.0.1:8000
```

*Nota: estos son pasos generales de instalación para Laravel. La configuración definitiva depende del motor de base de datos y del entorno utilizado.*

## 10. Pruebas funcionales propuestas

Se proponen las siguientes pruebas para verificar el funcionamiento del sistema:

| N.º | Prueba | Resultado esperado |
|---|---|---|
| 1 | Registrar un cliente | Aparece en el listado |
| 2 | Registrar un documento duplicado | El sistema rechaza el registro |
| 3 | Registrar un artículo | Aparece en el catálogo |
| 4 | Incrementar el stock | Aumentan las existencias |
| 5 | Generar una factura válida | Se registra la venta y disminuye el stock |
| 6 | Facturar más unidades de las disponibles | Se rechaza la operación |
| 7 | Registrar una devolución válida | Aumenta el stock |
| 8 | Devolver más unidades de las facturadas | Se rechaza la operación |

**Importante:** estas pruebas son propuestas de validación y no se afirma que hayan sido ejecutadas o aprobadas.

## 11. Mejoras futuras

Se identificaron las siguientes oportunidades de mejora:

- Utilizar tipos `DECIMAL(10,2)` para los importes monetarios.
- Cambiar los campos de fechas de texto a tipos `DATE` o `DATETIME`.
- Incorporar una clave primaria propia para la tabla de devoluciones.
- Mejorar las validaciones de cantidades en los detalles de factura.
- Implementar un historial de movimientos de inventario.
- Registrar fechas, usuarios responsables y motivos de los movimientos.
- Revisar la autenticación y autorización de las rutas.
- Incorporar pruebas automatizadas.
- Agregar paginación a los listados.
- Mejorar los mensajes de validación y confirmación.

## 12. Alcance actual

El sistema cuenta con operaciones de consulta y registro para los módulos principales.

Las rutas revisadas no incluyen operaciones generales de edición o eliminación de facturas. Por tanto, estas funcionalidades no se consideran disponibles en el alcance documentado.

## 13. Referencias

- **Repositorio GitHub:** https://github.com/alejoo505/Trabajo_Final_ServicioWeb
- Framework: [Laravel 9](https://laravel.com/docs/9.x)
- Lenguaje: [PHP](https://www.php.net/)
- Motor de plantillas: [Blade](https://laravel.com/docs/9.x/blade)

---

## 14. Información del proyecto

| Campo | Información |
|---|---|
| Proyecto | Sistema de Facturación e Inventario |
| Repositorio | Trabajo_Final_ServicioWeb |
| Curso | Servicio Web |
| Framework | Laravel 9 |
| Lenguaje | PHP |
| Arquitectura | Modelo–Vista–Controlador (MVC) |

**Proyecto académico desarrollado como trabajo final del curso de Servicio Web.**
