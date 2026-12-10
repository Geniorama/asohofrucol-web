-- ============================================================================
-- G08 (y base para G06) · Colores editables desde el CMS
-- Motor: SQL Server. Correr una sola vez en el demo y, tras aprobación, en producción.
-- Es seguro correrlo de nuevo: solo crea lo que falta.
-- ============================================================================

IF OBJECT_ID('dbo.colores', 'U') IS NULL
BEGIN
	CREATE TABLE dbo.colores (
		id       INT IDENTITY(1,1) PRIMARY KEY,
		clave    VARCHAR(50)   NOT NULL UNIQUE,   -- se usa como variable CSS --as-color-<clave>
		nombre   NVARCHAR(150) NOT NULL,          -- texto que ve el administrador
		valor    VARCHAR(7)    NOT NULL,          -- color hexadecimal, ej. #6C60EA
		estado   INT           NOT NULL DEFAULT 1,
		creado   DATETIME      NULL,
		editado  DATETIME      NULL
	);
END;

IF NOT EXISTS (SELECT 1 FROM dbo.colores WHERE clave = 'eventos')
	INSERT INTO dbo.colores (clave, nombre, valor, estado, creado)
	VALUES ('eventos', N'Eventos: fondos, textos e íconos (Home, Noticias y eventos, detalle)', '#6C60EA', 1, GETDATE());
