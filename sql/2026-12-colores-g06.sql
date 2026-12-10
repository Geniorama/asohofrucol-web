-- ============================================================================
-- G06 · Colores de los 3 bloques destacados de la Home (debajo del banner)
-- Requiere la tabla "colores" (sql/2026-12-colores-cms.sql).
-- Es seguro correrlo de nuevo: solo inserta lo que falta.
-- ============================================================================

IF NOT EXISTS (SELECT 1 FROM dbo.colores WHERE clave = 'home-bloque-1')
	INSERT INTO dbo.colores (clave, nombre, valor, estado, creado)
	VALUES ('home-bloque-1', N'Home: bloque destacado 1 (izquierda, debajo del banner)', '#00B300', 1, GETDATE());

IF NOT EXISTS (SELECT 1 FROM dbo.colores WHERE clave = 'home-bloque-2')
	INSERT INTO dbo.colores (clave, nombre, valor, estado, creado)
	VALUES ('home-bloque-2', N'Home: bloque destacado 2 (centro, debajo del banner)', '#FFE200', 1, GETDATE());

IF NOT EXISTS (SELECT 1 FROM dbo.colores WHERE clave = 'home-bloque-3')
	INSERT INTO dbo.colores (clave, nombre, valor, estado, creado)
	VALUES ('home-bloque-3', N'Home: bloque destacado 3 (derecha, debajo del banner)', '#FFB000', 1, GETDATE());
