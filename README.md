# SIGIV Pro — Sistema Integral de Gestión de Inventario y Ventas

Aplicación web PHP 8 + MySQL/MariaDB para ejecutar localmente con XAMPP.

# SIGIV Pro — Sistema Integral de Gestión de Inventario y Ventas

Aplicación web PHP 8 + MySQL/MariaDB para ejecutar localmente con XAMPP.

## Módulos incluidos
- Inicio de sesión con contraseñas cifradas y roles administrador/vendedor.
- Panel con indicadores y gráfico de ventas (Chart.js).
- Productos con SKU, costos, precios, existencias, stock mínimo y carga de fotografías.
- Categorías y clientes.
- Movimientos de inventario (entrada, salida y ajuste) con validación de existencias.
- Ventas con carrito de varios productos, descuento, transacción SQL y descuento automático del stock.
- Factura imprimible o guardable como PDF desde el navegador.
- Reportes de ventas y ganancia bruta estimada.
- Usuarios (solo administrador) y auditoría.
- Consultas preparadas PDO, escape HTML, sesiones y token CSRF en formularios POST.

## Instalación en Windows + XAMPP
1. Copia la carpeta `SIGIV_PRO` dentro de `C:\xampp\htdocs`.
2. Abre XAMPP Control Panel e inicia Apache y MySQL.
3. Entra en `http://localhost/phpmyadmin`.
4. Importa `database/sigiv_pro.sql` (crea la base de datos `sigiv_pro`).
5. Revisa `config/config.php`. La configuración predeterminada es usuario MySQL `root` y contraseña vacía.
6. Abre `http://localhost/SIGIV_PRO/setup.php` para crear el administrador inicial.
7. Inicia sesión en `http://localhost/SIGIV_PRO/`.
8. Elimina `setup.php` después de crear el administrador.

## Credenciales iniciales
- Correo: `admin@sigiv.local`
- Contraseña: `Admin123!`
- Cambia la contraseña inicial antes de usar el sistema con datos reales. Para uso académico local, el administrador se crea una sola vez y `setup.php` debe eliminarse inmediatamente.

## Requisitos
- PHP 8.0 o superior con PDO MySQL y Fileinfo/GD habilitados.
- MySQL 5.7+ o MariaDB 10.4+.
- Permiso de escritura en `uploads/products` para guardar imágenes.
- Conexión a Internet para Google Fonts y Chart.js CDN (el resto de la interfaz funciona localmente; el gráfico requiere Chart.js).

## Notas importantes
- Este proyecto usa una base separada llamada `sigiv_pro` para no sobrescribir tu base anterior `sigiv`.
- La factura se puede imprimir o guardar como PDF desde el diálogo de impresión del navegador.
- La ganancia reportada es una estimación bruta basada en precio de venta menos costo registrado; no incluye gastos operativos ni impuestos.
- Es un proyecto académico local. Antes de desplegarlo públicamente se requiere endurecimiento adicional, HTTPS, copias de seguridad, política de contraseñas, controles de permisos por acción y revisión de seguridad.

# SIGIV-PRO
Sistema Integral de Gestión de Inventario y Ventas.

