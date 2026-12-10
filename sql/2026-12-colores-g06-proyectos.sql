-- ============================================================================
-- G06 · Colores de la página Proyectos
-- Requiere la tabla "colores" (sql/2026-12-colores-cms.sql).
-- Es seguro correrlo de nuevo: solo inserta lo que falta.
-- ============================================================================

IF NOT EXISTS (SELECT 1 FROM dbo.colores WHERE clave = 'proyectos-principal')
	INSERT INTO dbo.colores (clave, nombre, valor, estado, creado)
	VALUES ('proyectos-principal', N'Proyectos: color principal (submenú, franjas, títulos y líneas)', '#01D9BE', 1, GETDATE());

IF NOT EXISTS (SELECT 1 FROM dbo.colores WHERE clave = 'proyectos-destacado')
	INSERT INTO dbo.colores (clave, nombre, valor, estado, creado)
	VALUES ('proyectos-destacado', N'Proyectos: caja amarilla de texto destacado', '#FFE200', 1, GETDATE());
