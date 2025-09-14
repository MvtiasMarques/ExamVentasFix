# VentasFix - Sistema de Gestión de Ventas

## Descripción del Proyecto

VentasFix es un sistema web de gestión de ventas desarrollado con Laravel 11 y PHP 8.2. El sistema permite administrar usuarios, productos y clientes a través de una interfaz web amigable y también proporciona una API REST para integración con sistemas externos.

## Características Principales

- **Gestión de Usuarios**: Crear, listar, editar y eliminar usuarios del sistema
- **Gestión de Productos**: Administrar catálogo de productos con información completa
- **Gestión de Clientes**: Manejo de clientes empresariales con datos de contacto
- **Dashboard**: Panel principal con estadísticas del sistema
- **API REST**: Endpoints para integración con aplicaciones externas
- **Autenticación**: Sistema de login seguro con protección de rutas

## Tecnologías Utilizadas

- **Backend**: PHP 8.2, Laravel 11
- **Frontend**: Bootstrap 5, Template Vuexy
- **Base de Datos**: SQLite
- **Autenticación**: Laravel Sanctum
- **Servidor Web**: Servidor integrado de Laravel

## Instalación y Configuración

1. Clonar el repositorio
2. Instalar dependencias: `composer install`
3. Configurar base de datos: Las migraciones ya están ejecutadas
4. Iniciar servidor: `php artisan serve`
5. Acceder en: http://127.0.0.1:8000

## Credenciales de Acceso

- **Email**: admin.sistema@ventasfix.cl
- **Contraseña**: password123

## Estructura del Sistema

### Módulos Web
- Dashboard con estadísticas
- Usuarios (CRUD completo)
- Productos (CRUD completo)
- Clientes (CRUD completo)

### API Endpoints
- POST /api/login - Autenticación
- GET/POST/PUT/DELETE /api/users - Gestión de usuarios
- GET/POST/PUT/DELETE /api/products - Gestión de productos
- GET/POST/PUT/DELETE /api/clients - Gestión de clientes

## Funcionalidades Implementadas

✅ Control de usuarios del sistema
✅ Control de productos con cálculo automático de IVA (19%)
✅ Control de clientes empresariales
✅ Dashboard con información estadística
✅ Sistema de autenticación web y API
✅ Validaciones en todos los formularios
✅ Interfaz responsive usando template Vuexy

## Desarrollo

Este proyecto  desarrollado para el curso de Desarrollo de Software Web, en el Instituto San Sebastian siguiendo los requerimientos solicitados para el sistema de VentasFix.
