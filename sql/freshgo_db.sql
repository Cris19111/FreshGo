-- =====================================================
-- FreshGo Market — Base de Datos
-- Proyecto 2: Desarrollo de Software VII — UTP 2026
-- =====================================================

-- Crear la base de datos
DROP DATABASE IF EXISTS freshgo_db;
CREATE DATABASE freshgo_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE freshgo_db;

-- =====================================================
-- TABLA 1: Usuarios
-- =====================================================
CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    rol ENUM('cliente', 'admin') DEFAULT 'cliente',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- =====================================================
-- TABLA 2: Categorías
-- =====================================================
CREATE TABLE categorias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    descripcion TEXT,
    imagen_url VARCHAR(500)
) ENGINE=InnoDB;

-- =====================================================
-- TABLA 3: Productos
-- =====================================================
CREATE TABLE productos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(150) NOT NULL,
    descripcion TEXT,
    precio DECIMAL(10,2) NOT NULL,
    imagen_url VARCHAR(500),
    categoria_id INT,
    stock INT DEFAULT 100,
    destacado TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (categoria_id) REFERENCES categorias(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- =====================================================
-- TABLA 4: Pedidos
-- =====================================================
CREATE TABLE pedidos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    total DECIMAL(10,2) NOT NULL,
    estado ENUM('pendiente','procesando','enviado','entregado') DEFAULT 'pendiente',
    direccion VARCHAR(300),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- =====================================================
-- TABLA 5: Detalle de Pedidos
-- =====================================================
CREATE TABLE detalle_pedidos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pedido_id INT NOT NULL,
    producto_id INT NOT NULL,
    cantidad INT NOT NULL,
    precio_unitario DECIMAL(10,2) NOT NULL,
    subtotal DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (pedido_id) REFERENCES pedidos(id) ON DELETE CASCADE,
    FOREIGN KEY (producto_id) REFERENCES productos(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- =====================================================
-- TABLA 6: Mensajes de Contacto
-- =====================================================
CREATE TABLE contacto (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    mensaje TEXT NOT NULL,
    leido TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- =====================================================
-- DATOS INICIALES: Categorías
-- =====================================================
INSERT INTO categorias (nombre, descripcion, imagen_url) VALUES
('Vegetales Frescos', 'Vegetales orgánicos cultivados localmente, frescos y de la mejor calidad.', 'https://images.unsplash.com/photo-1540420773420-3366772f4999?w=600'),
('Frutas de Temporada', 'Frutas frescas y jugosas, seleccionadas en su punto óptimo de madurez.', 'https://images.unsplash.com/photo-1619566636858-adf3ef46400b?w=600'),
('Lácteos y Huevos', 'Productos lácteos frescos y huevos de granja, sin hormonas ni antibióticos.', 'https://images.unsplash.com/photo-1628088062854-d1870b4553da?w=600');

-- =====================================================
-- DATOS INICIALES: Productos
-- =====================================================

-- Vegetales (categoria_id = 1)
INSERT INTO productos (nombre, descripcion, precio, imagen_url, categoria_id, stock, destacado) VALUES
('Lechuga Orgánica', 'Lechuga fresca cultivada sin pesticidas, crujiente y perfecta para ensaladas.', 1.50, 'https://static.vecteezy.com/system/resources/previews/033/302/963/non_2x/lettuce-with-ai-generated-free-png.png', 1, 150, 1),
('Brócoli', 'Brócoli fresco rico en vitaminas y minerales, ideal para una alimentación saludable.', 2.00, 'https://oleveg.com/wp-content/uploads/2018/09/brocoli_peq_2.png', 1, 120, 0),
('Papas', 'Papas frescas de cosecha local, versátiles para cualquier receta.', 1.75, 'https://images.unsplash.com/photo-1518977676601-b53f82aba655?w=600', 1, 200, 0),
('Tomates', 'Tomates maduros y jugosos, perfectos para salsas y ensaladas.', 2.25, 'https://images.unsplash.com/photo-1592924357228-91a4daadcfea?w=600', 1, 180, 1),
('Cebollas', 'Cebollas frescas con un sabor intenso, esenciales en la cocina panameña.', 1.20, 'https://images.unsplash.com/photo-1604565000762-b1bea0d939b7?w=600', 1, 200, 0),
('Zanahorias Orgánicas', 'Cultivadas sin pesticidas, dulces y crujientes. Ideales para jugos y ensaladas.', 1.80, 'https://images.unsplash.com/photo-1598170845058-32b9d6a5da37?w=600', 1, 160, 1),
('Aguacates', 'Aguacates cremosos y nutritivos, ricos en grasas saludables.', 3.50, 'https://images.unsplash.com/photo-1571433080249-166ee89d97ac?w=600', 1, 100, 1),
('Pepinos', 'Pepinos frescos y crujientes, perfectos para ensaladas y snacks saludables.', 1.10, 'https://images.unsplash.com/photo-1518568740560-3331ec85c895?w=600', 1, 140, 0);

-- Frutas (categoria_id = 2)
INSERT INTO productos (nombre, descripcion, precio, imagen_url, categoria_id, stock, destacado) VALUES
('Manzanas', 'Manzanas frescas y jugosas, ideales para cualquier momento del día.', 2.50, 'https://images.unsplash.com/photo-1567306226416-28f0efdc88ce?w=600', 2, 200, 1),
('Cítricos Mixtos', 'Naranjas, limones y toronjas llenas de vitamina C para fortalecer tu salud.', 3.00, 'https://images.unsplash.com/photo-1615485925600-97237c4fc1ec?w=600', 2, 150, 0),
('Plátanos', 'Excelente fuente de potasio y energía natural, perfectos para el desayuno.', 1.25, 'https://images.unsplash.com/photo-1528825871115-3581a5387919?w=600', 2, 250, 1),
('Mangos Frescos', 'Mangos dulces y tropicales de la mejor calidad, sabor panameño auténtico.', 2.75, 'https://images.unsplash.com/photo-1601493700631-2b16ec4b4716?w=600', 2, 120, 1),
('Fresas', 'Fresas rojas y dulces, ideales para postres y batidos naturales.', 4.00, 'https://images.unsplash.com/photo-1464965911861-746a04b4bca6?w=600', 2, 80, 0),
('Piña', 'Piña tropical dulce y refrescante, rica en bromelina y vitamina C.', 3.50, 'https://images.unsplash.com/photo-1550258987-190a2d41a8ba?w=600', 2, 90, 0);

-- Lácteos y Huevos (categoria_id = 3)
INSERT INTO productos (nombre, descripcion, precio, imagen_url, categoria_id, stock, destacado) VALUES
('Leche Entera', 'Leche fresca de vaca, pasteurizada y con todo su valor nutricional.', 1.85, 'https://images.unsplash.com/photo-1563636619-e9143da7973b?w=600', 3, 100, 1),
('Huevos de Granja', 'Huevos frescos de gallinas criadas en libertad, docena completa.', 3.50, 'https://images.unsplash.com/photo-1582722872445-44dc5f7e3c8f?w=600', 3, 80, 1),
('Queso Blanco', 'Queso blanco fresco artesanal, ideal para acompañar tus comidas.', 4.25, 'https://images.unsplash.com/photo-1486297678162-eb2a19b0a32d?w=600', 3, 60, 0),
('Yogurt Natural', 'Yogurt natural sin azúcar añadida, probióticos para tu salud digestiva.', 2.50, 'https://images.unsplash.com/photo-1488477181946-6428a0291777?w=600', 3, 90, 0);

-- =====================================================
-- USUARIO ADMINISTRADOR POR DEFECTO
-- Contraseña: admin123
-- =====================================================
INSERT INTO usuarios (nombre, email, password_hash, rol) VALUES
('Administrador', 'admin@freshgo.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

-- =====================================================
-- PROCEDIMIENTO ALMACENADO: sp_crear_pedido
-- Crea un pedido con sus detalles y actualiza el stock
-- =====================================================
DELIMITER //

CREATE PROCEDURE sp_crear_pedido(
    IN p_usuario_id INT,
    IN p_direccion VARCHAR(300),
    OUT p_pedido_id INT,
    OUT p_total DECIMAL(10,2)
)
BEGIN
    DECLARE v_total DECIMAL(10,2) DEFAULT 0;
    DECLARE v_pedido_id INT;

    -- Iniciar transacción
    DECLARE EXIT HANDLER FOR SQLEXCEPTION
    BEGIN
        ROLLBACK;
        SET p_pedido_id = -1;
        SET p_total = 0;
    END;

    START TRANSACTION;

    -- Crear tabla temporal para los items del carrito
    -- Los items se insertan antes de llamar este procedimiento
    -- usando la tabla temporal carrito_temp

    -- Calcular el total
    SELECT COALESCE(SUM(p.precio * ct.cantidad), 0) INTO v_total
    FROM carrito_temp ct
    INNER JOIN productos p ON p.id = ct.producto_id;

    -- Validar que hay productos
    IF v_total = 0 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'El carrito está vacío';
    END IF;

    -- Insertar el pedido
    INSERT INTO pedidos (usuario_id, total, estado, direccion)
    VALUES (p_usuario_id, v_total, 'pendiente', p_direccion);

    SET v_pedido_id = LAST_INSERT_ID();

    -- Insertar los detalles del pedido
    INSERT INTO detalle_pedidos (pedido_id, producto_id, cantidad, precio_unitario, subtotal)
    SELECT v_pedido_id, ct.producto_id, ct.cantidad, p.precio, (p.precio * ct.cantidad)
    FROM carrito_temp ct
    INNER JOIN productos p ON p.id = ct.producto_id;

    -- Actualizar el stock de los productos
    UPDATE productos p
    INNER JOIN carrito_temp ct ON p.id = ct.producto_id
    SET p.stock = p.stock - ct.cantidad
    WHERE p.stock >= ct.cantidad;

    -- Verificar que el stock fue suficiente
    IF ROW_COUNT() < (SELECT COUNT(*) FROM carrito_temp) THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Stock insuficiente para uno o más productos';
    END IF;

    COMMIT;

    SET p_pedido_id = v_pedido_id;
    SET p_total = v_total;
END //

DELIMITER ;

-- =====================================================
-- TABLA TEMPORAL para el procedimiento almacenado
-- =====================================================
CREATE TABLE IF NOT EXISTS carrito_temp (
    id INT AUTO_INCREMENT PRIMARY KEY,
    producto_id INT NOT NULL,
    cantidad INT NOT NULL
) ENGINE=InnoDB;
