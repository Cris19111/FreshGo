# 🥬 FreshGo Market

**Supermercado Online** — Proyecto 2 | Desarrollo de Software VII | UTP 2026

Sitio web dinámico con PHP, MySQL y arquitectura MVC para la compra de productos frescos, orgánicos y saludables con entrega a domicilio en Panamá.

---

## 📋 Requisitos Previos

Asegúrate de tener instalado lo siguiente en tu sistema:

| Software | Versión mínima | Verificar con |
|---|---|---|
| PHP | 8.0+ | `php --version` |
| MariaDB / MySQL | 10.x / 8.x | `mysql --version` |
| PHP PDO MySQL | — | `php -m \| grep pdo_mysql` |

### Instalar dependencias (Fedora/RHEL)

```bash
sudo dnf install -y php php-mysqlnd mariadb-server
```

### Instalar dependencias (Ubuntu/Debian)

```bash
sudo apt install -y php php-mysql mariadb-server
```

---

## 🚀 Instrucciones para Correr el Proyecto

### Paso 1: Clonar el repositorio

```bash
git clone https://github.com/Cris19111/FreshGo.git
cd FreshGo
```

### Paso 2: Iniciar el servicio de base de datos

```bash
sudo systemctl start mariadb
```

Para que inicie automáticamente al encender la computadora:

```bash
sudo systemctl enable mariadb
```

### Paso 3: Importar la base de datos

```bash
sudo mysql < sql/freshgo_db.sql
```

Para verificar que se creó correctamente:

```bash
sudo mysql -e "USE freshgo_db; SHOW TABLES;"
```

Deberías ver estas 7 tablas:

```
+------------------------+
| Tables_in_freshgo_db   |
+------------------------+
| carrito_temp           |
| categorias             |
| contacto               |
| detalle_pedidos        |
| pedidos                |
| productos              |
| usuarios               |
+------------------------+
```

### Paso 4: Configurar credenciales de la base de datos

Si tu MySQL/MariaDB usa un usuario o contraseña diferente a `root` sin contraseña, edita el archivo `config/database.php`:

```php
private $host = 'localhost';
private $dbname = 'freshgo_db';
private $username = 'root';       // ← Cambiar si es necesario
private $password = '';           // ← Cambiar si es necesario
```

### Paso 5: Iniciar el servidor PHP

```bash
php -S localhost:8000
```

### Paso 6: Abrir en el navegador

```
http://localhost:8000/index.php
```

---

## 🔐 Credenciales por Defecto

| Rol | Email | Contraseña |
|---|---|---|
| Administrador | `admin@freshgo.com` | `admin123` |

También puedes crear tu propia cuenta desde la página de **Registro**.

---

## 🗂 Estructura del Proyecto (MVC)

```
FreshGo/
├── index.php                    ← Front Controller / Router
├── config/
│   └── database.php             ← Conexión PDO Singleton
├── controllers/
│   ├── HomeController.php       ← Página de inicio
│   ├── ProductoController.php   ← Catálogo + búsqueda
│   ├── AuthController.php       ← Login / Registro / Logout
│   ├── CarritoController.php    ← Carrito de compras + Checkout
│   ├── PedidoController.php     ← Historial de pedidos
│   ├── ContactoController.php   ← Formulario de contacto
│   └── ApiController.php        ← Web Service REST (JSON)
├── models/
│   ├── Usuario.php              ← Autenticación con password_hash
│   ├── Producto.php             ← CRUD de productos
│   ├── Categoria.php            ← Categorías con conteo
│   ├── Pedido.php               ← Pedidos (usa stored procedure)
│   └── Contacto.php             ← Mensajes de contacto
├── views/
│   ├── layout/header.php        ← Navegación + sesión + alertas
│   ├── layout/footer.php        ← Footer reutilizable
│   ├── home/index.php           ← Productos destacados
│   ├── productos/index.php      ← Catálogo completo
│   ├── productos/categoria.php  ← Filtrado por categoría
│   ├── auth/login.php           ← Login con cookie "recordar"
│   ├── auth/registro.php        ← Registro con validación
│   ├── carrito/index.php        ← Carrito + checkout
│   ├── pedidos/historial.php    ← Historial de pedidos
│   ├── pedidos/detalle.php      ← Detalle de un pedido
│   ├── nosotros/index.php       ← Historia / Misión / Visión
│   ├── servicios/index.php      ← Servicios ofrecidos
│   └── contacto/index.php       ← Formulario con CSRF
├── css/estilos.css              ← Estilos + animaciones
├── js/script.js                 ← Validación + consumo API REST
├── sql/freshgo_db.sql           ← Base de datos + seed + SP
└── img/                         ← Imágenes del sitio
```

---

## 🌐 Web Service REST (API)

El sistema incluye un Web Service REST que devuelve datos en formato JSON:

| Endpoint | Descripción |
|---|---|
| `index.php?page=api&action=productos` | Lista todos los productos |
| `index.php?page=api&action=productos&id=1` | Detalle de un producto |
| `index.php?page=api&action=productos&categoria_id=1` | Productos por categoría |
| `index.php?page=api&action=categorias` | Lista todas las categorías |

Ejemplo:

```bash
curl http://localhost:8000/index.php?page=api&action=productos
```

---

## 🔒 Seguridad Implementada

- **Contraseñas**: Hasheadas con `password_hash()` / `password_verify()`
- **SQL Injection**: Prevenido con Prepared Statements (PDO)
- **XSS**: `htmlspecialchars()` en todas las salidas
- **CSRF**: Tokens en todos los formularios POST
- **Sanitización**: `filter_input()` / `filter_var()` en entradas

---

## 🍪 Cookies y Sesiones

| Funcionalidad | Mecanismo |
|---|---|
| Autenticación | `$_SESSION['usuario_id']`, `$_SESSION['usuario_nombre']` |
| Carrito de compras | `$_SESSION['carrito']` |
| Recordar email en login | `$_COOKIE['freshgo_email']` (30 días) |
| Mensajes flash | `$_SESSION['success']`, `$_SESSION['error']` |

---

## 📦 Base de Datos

- **6 tablas** relacionadas: `usuarios`, `categorias`, `productos`, `pedidos`, `detalle_pedidos`, `contacto`
- **20 productos** precargados en 3 categorías
- **Procedimiento almacenado**: `sp_crear_pedido` — crea pedidos con transacciones y actualiza stock

### Comandos útiles para verificar datos

```bash
# Ver productos
sudo mysql -e "SELECT id, nombre, precio FROM freshgo_db.productos;"

# Ver usuarios
sudo mysql -e "SELECT id, nombre, email, rol FROM freshgo_db.usuarios;"

# Ver pedidos
sudo mysql -e "SELECT * FROM freshgo_db.pedidos;"

# Resumen general
sudo mysql -e "
USE freshgo_db;
SELECT 'Categorías' AS Tabla, COUNT(*) AS Total FROM categorias
UNION SELECT 'Productos', COUNT(*) FROM productos
UNION SELECT 'Usuarios', COUNT(*) FROM usuarios
UNION SELECT 'Pedidos', COUNT(*) FROM pedidos
UNION SELECT 'Contacto', COUNT(*) FROM contacto;
"
```

---

## 👥 Autores

- **Cris** — Universidad Tecnológica de Panamá

---

## 📄 Licencia

Proyecto académico — UTP 2026
