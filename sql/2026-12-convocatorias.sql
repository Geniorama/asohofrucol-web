-- ============================================================================
-- A·AS-8 · G13 · Página de Convocatorias (repositorio + detalle) ASOHOFRUCOL / FNFH
-- Motor: SQL Server. Correr en el demo y, tras aprobación, en producción:
--   sqlcmd -S localhost -d asohofrucol -E -i sql\2026-12-convocatorias.sql
-- Es seguro correrlo de nuevo: solo crea lo que falta y no pisa lo editado en el CMS.
-- Las convocatorias antiguas (noticias con tipo=2) NO se migran: se listan como
-- históricas (Cerrada) y enlazan a su noticia (decisión de Angel, 11 dic).
-- ============================================================================

-- 1. Tipos de convocatoria (administrables)
IF OBJECT_ID('dbo.convocatoria_tipos', 'U') IS NULL
BEGIN
	CREATE TABLE dbo.convocatoria_tipos (
		id      INT IDENTITY(1,1) PRIMARY KEY,
		nombre  NVARCHAR(100) NOT NULL,
		orden   INT           NOT NULL DEFAULT 0,
		estado  INT           NOT NULL DEFAULT 1
	);
	INSERT INTO dbo.convocatoria_tipos (nombre, orden) VALUES
		(N'Laboral', 1), (N'Electoral', 2), (N'Contrataci&oacute;n', 3), (N'Proyectos', 4);
END;
GO

-- 2. Convocatorias
IF OBJECT_ID('dbo.convocatorias', 'U') IS NULL
BEGIN
	CREATE TABLE dbo.convocatorias (
		id              INT IDENTITY(1,1) PRIMARY KEY,
		numero          NVARCHAR(40)   NULL,      -- ej. 047-2026
		titulo          NVARCHAR(400)  NOT NULL,
		descripcion     NVARCHAR(1500) NULL,
		tipo_id         INT            NULL,
		fecha           DATE           NOT NULL,  -- fecha de publicación (orden y filtro por año)
		fecha_cierre    DATETIME       NULL,      -- vacía = sin fecha de cierre
		prorroga        DATETIME       NULL,      -- si existe, reemplaza la fecha de cierre
		estado_manual   VARCHAR(10)    NOT NULL DEFAULT 'auto', -- auto | vigente | cerrada
		campos          NVARCHAR(MAX)  NULL,      -- JSON [{"etiqueta":"Dirigido a","valor":"..."}]
		destino         VARCHAR(10)    NOT NULL DEFAULT 'detalle', -- detalle | pdf
		pdf_url         NVARCHAR(500)  NULL,      -- cuando destino = pdf
		publicado       INT            NOT NULL DEFAULT 0,
		creado          DATETIME       NULL,
		editado         DATETIME       NULL
	);
	CREATE INDEX ix_convocatorias_fecha ON dbo.convocatorias (publicado, fecha);
END;
GO

-- 3. Bloques de contenido del detalle (reordenables)
IF OBJECT_ID('dbo.convocatoria_bloques', 'U') IS NULL
BEGIN
	CREATE TABLE dbo.convocatoria_bloques (
		id              INT IDENTITY(1,1) PRIMARY KEY,
		convocatoria_id INT            NOT NULL,
		tipo            VARCHAR(20)    NOT NULL,  -- texto | imagen | pdf | formularios | tabla
		titulo          NVARCHAR(300)  NULL,
		contenido       NVARCHAR(MAX)  NULL,      -- HTML (texto, tabla) o introducción
		archivo         NVARCHAR(500)  NULL,      -- imagen o PDF
		alt             NVARCHAR(300)  NULL,      -- texto alternativo de la imagen
		datos           NVARCHAR(MAX)  NULL,      -- JSON de formularios [{"nombre","plataforma","url"}]
		actualizacion   INT            NOT NULL DEFAULT 0, -- PDF que se lista como actualización (adenda, resultados...)
		orden           INT            NOT NULL DEFAULT 0,
		estado          INT            NOT NULL DEFAULT 1,
		creado          DATETIME       NULL,
		editado         DATETIME       NULL
	);
	CREATE INDEX ix_convocatoria_bloques ON dbo.convocatoria_bloques (convocatoria_id, orden);
END;
GO

-- 4. Textos de la página (descripción y banner)
IF OBJECT_ID('dbo.convocatorias_datos', 'U') IS NULL
BEGIN
	CREATE TABLE dbo.convocatorias_datos (
		clave   VARCHAR(50)    NOT NULL PRIMARY KEY,
		valor   NVARCHAR(1500) NULL,
		editado DATETIME       NULL
	);
	INSERT INTO dbo.convocatorias_datos (clave, valor, editado) VALUES
		('descripcion', N'Consulte las convocatorias laborales, electorales y de contrataci&oacute;n de ASOHOFRUCOL y el Fondo Nacional de Fomento Hortifrut&iacute;cola.', GETDATE()),
		('banner', N'', GETDATE()),
		('banner_alt', N'', GETDATE());
END;
GO

-- 5. El menú y el footer apuntan a la página nueva
UPDATE dbo.menu_items SET url = 'convocatorias', editado = GETDATE()
	WHERE url = 'noticiasyeventos#convocatorias';
GO
IF OBJECT_ID('dbo.footer_items', 'U') IS NOT NULL
	UPDATE dbo.footer_items SET url = 'convocatorias', editado = GETDATE()
		WHERE url = 'noticiasyeventos#convocatorias';
GO
