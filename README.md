# Chamy's Cafe & Restaurant (ChamyBurguerEats)

Sistema web de pedidos en línea y panel administrativo para restaurante, desarrollado con PHP, MySQL, JavaScript y CSS.

## Qué hace

### Parte del cliente
1. **Selección de entrega (`index.php`):** Al entrar, el cliente elige si su pedido es para comer en el local (eligiendo una mesa disponible), para llevar o a domicilio.
2. **Menú y carrito (`menu.php`):** Muestra el catálogo cargado desde MySQL dividido por categorías:
   - Hamburguesas
   - Pastas
   - Entradas y snacks
   - Bebidas
   - Desayunos
3. **Pago y ticket (`pago.php`, `registrarPago.php`, `ticket.php`):** Permite elegir entre pago en efectivo, tarjeta en sucursal o transferencia bancaria (subiendo comprobante de pago), y genera el ticket de la orden. Si el cliente ya tiene una orden activa en sesión, lo redirige automáticamente a su ticket.

### Panel de administración (`/admin`)
Cuenta con un acceso privado (`admin/index.php`) para el personal del restaurante desde donde se puede:
- Ver el historial completo de órdenes (`admin/todas.php`)
- Consultar las órdenes del día (`admin/hoy.php`)
- Revisar órdenes pendientes por atender (`admin/revisar.php`)
- Administrar la disponibilidad de las mesas (`admin/mesas.php`)

## Tecnologías

- **Backend:** PHP (`mysqli`, sesiones)
- **Base de datos:** MySQL
- **Frontend:** HTML, CSS, JavaScript y jQuery

## Estructura principal

```text
├── admin/              # Panel de administración, login y scripts AJAX/PHP
├── php/                # Consultas del menú, mesas y cancelación de órdenes
├── scripts/            # Lógica del carrito, validaciones y flujo de pago
├── styles/             # Hojas de estilo del sitio
├── img/                # Imágenes del menú e íconos
├── chamyburguereats.sql# Estructura y catálogo inicial (comidas, menú y mesas)
├── ordenes.sql         # Estructura de la tabla de órdenes
├── conexion.example.php# Plantilla de conexión a la base de datos
└── index.php           # Página de inicio
```

## Cómo correrlo en local

1. Clona o descarga el repositorio dentro de la carpeta pública de tu servidor local (por ejemplo `htdocs` en XAMPP o `www` en Laragon).
2. Crea una base de datos llamada `chamyburguereats` en MySQL.
3. Importa primero `chamyburguereats.sql` y después `ordenes.sql`.
   - *Nota:* Si vas a usar el panel `/admin`, asegúrate de tener creada la tabla `usuarios` (`name`, `pass` con hash SHA-256), ya que no viene incluida en los `.sql`.
4. Copia `conexion.example.php` y renómbralo a `conexion.php`.
5. Abre `conexion.php` y coloca los datos de tu servidor MySQL local:
   ```php
   $conexion = new mysqli('localhost', 'tu_usuario', 'tu_password', 'chamyburguereats');
   ```
6. Abre `http://localhost/chamys` en tu navegador.
