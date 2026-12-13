-- 1. Departamentos
-- Generates: id_departamento = 1 (Herramientas), 2 (Jardinería)
INSERT INTO Departamentos (nombre) VALUES
('Herramientas'),
('Jardinería');

-- 2. Categorias
-- Generates: id_categoria = 1 (Eléctricas), 2 (Manuales), 3 (Plantas)
INSERT INTO Categorias (id_departamento, nombre) VALUES
(1, 'Herramientas Eléctricas'), -- Belongs to Herramientas
(1, 'Herramientas Manuales'),   -- Belongs to Herramientas
(2, 'Plantas y Flores');         -- Belongs to Jardinería

-- 3. Productos
-- Generates: id_producto = 1 (Taladro), 2 (Destornillador), 3 (Podadora), 4 (Maceta)
INSERT INTO Productos (id_categoria, nombre, precio_venta, stock) VALUES
(1, 'Taladro Inalámbrico 20V', 129.99, 50),
(2, 'Juego de Destornilladores (10 pzas)', 19.99, 100),
(3, 'Podadora de Césped a Gasolina', 299.99, 15),
(3, 'Maceta de Cerámica Grande', 24.99, 80);

-- 4. Clientes
-- Generates: id_cliente = 1 (Juan), 2 (María)
INSERT INTO Clientes (nombre) VALUES
('Juan Pérez'),
('María Rodríguez');

-- 5. Cajas
-- Generates: id_caja = 1 (Caja 101), 2 (Caja 102)
INSERT INTO Cajas (numero) VALUES
(101),
(102);

-- 6. Ventas
-- Generates: id_venta = 1, 2
INSERT INTO Ventas (id_cliente, id_caja, fecha, total) VALUES
(1, 1, '2023-10-25', 139.98), -- Juan Pérez at Caja 101
(2, 2, '2023-10-26', 24.99);   -- María Rodríguez at Caja 102

-- 7. Detalle_Ventas
-- Generates: id_detalle = 1, 2, 3
-- Subtotal formula: (precio * cantidad) - descuento
INSERT INTO Detalle_Ventas (id_venta, id_producto, cantidad, precio, descuento, subtotal) VALUES
(1, 1, 1, 129.99, 10.00, 119.99), -- 1 Taladro (with $10 discount)
(1, 2, 1, 19.99, 0.00, 19.99),    -- 1 Destornillador (no discount)
(2, 4, 1, 24.99, 0.00, 24.99);    -- 1 Maceta (no discount)

-- 8. Descuentos
-- Generates: id_descuento = 1, 2
INSERT INTO Descuentos (id_producto, porcentaje, fecha_inicio, fecha_fin) VALUES
(1, 10.00, '2023-10-01', '2023-10-31'), -- 10% off Taladro for October
(3, 15.00, '2023-11-01', '2023-11-15'); -- 15% off Podadora for November

-- 9. Proveedores
-- Generates: id_proveedor = 1 (Truper), 2 (Horticultura)
INSERT INTO Proveedores (nombre) VALUES
('Truper S.A. de C.V.'),
('Horticultura del Norte');

-- 10. Compras
-- Generates: id_compra = 1, 2
INSERT INTO Compras (id_proveedor, fecha, factura, total) VALUES
(1, '2023-10-10', 'F-9011', 1200.00), -- Purchase from Truper
(2, '2023-10-12', 'F-4432', 300.00);   -- Purchase from Horticultura

-- 11. Detalle_Compras
-- Generates: id_detalle = 1, 2, 3
INSERT INTO Detalle_Compras (id_compra, id_producto, cantidad, costo, subtotal) VALUES
(1, 1, 10, 90.00, 900.00),  -- Bought 10 Taladros at $90 wholesale cost
(1, 2, 30, 10.00, 300.00),  -- Bought 30 Destornilladores at $10 wholesale cost
(2, 4, 20, 15.00, 300.00);  -- Bought 20 Macetas at $15 wholesale cost
