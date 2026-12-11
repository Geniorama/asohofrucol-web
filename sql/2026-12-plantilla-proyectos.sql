-- ============================================================================
-- A·AS-8 · G14 · Plantilla administrable de Proyectos
-- Motor: SQL Server. Correr en el demo y, tras aprobación, en producción:
--   sqlcmd -S localhost -d asohofrucol -E -i sql\2026-12-plantilla-proyectos.sql
-- Es seguro correrlo de nuevo: solo crea lo que falta.
-- ============================================================================

-- 1. Páginas de proyecto (cada una con su configuración y colores)
IF OBJECT_ID('dbo.plantilla_paginas', 'U') IS NULL
BEGIN
	CREATE TABLE dbo.plantilla_paginas (
		id          INT IDENTITY(1,1) PRIMARY KEY,
		slug        VARCHAR(120)   NOT NULL,     -- dirección: /proyecto-pagina?p=slug
		titulo      NVARCHAR(200)  NOT NULL,
		descripcion NVARCHAR(1500) NULL,
		icono       NVARCHAR(500)  NULL,         -- imagen del círculo del encabezado (opcional)
		color       VARCHAR(7)     NOT NULL DEFAULT '#00A0A6', -- color principal
		color2      VARCHAR(7)     NOT NULL DEFAULT '#FFE200', -- color de acento
		banner      NVARCHAR(500)  NULL,
		banner_alt  NVARCHAR(300)  NULL,
		menu        INT            NOT NULL DEFAULT 1, -- mostrar menú interno
		publicado   INT            NOT NULL DEFAULT 0,
		creado      DATETIME       NULL,
		editado     DATETIME       NULL
	);
	CREATE UNIQUE INDEX ux_plantilla_paginas_slug ON dbo.plantilla_paginas (slug);
END;
GO

-- 2. Bloques (componentes) de cada página, reordenables
IF OBJECT_ID('dbo.plantilla_bloques', 'U') IS NULL
BEGIN
	CREATE TABLE dbo.plantilla_bloques (
		id          INT IDENTITY(1,1) PRIMARY KEY,
		pagina_id   INT            NOT NULL,
		tipo        VARCHAR(20)    NOT NULL, -- seccion | texto | imagen_texto | imagen | frase | grafica | powerbi | modulo
		ancho       VARCHAR(10)    NOT NULL DEFAULT 'completo', -- completo | mitad | tercio
		titulo      NVARCHAR(300)  NULL,
		contenido   NVARCHAR(MAX)  NULL,     -- HTML del editor
		imagen      NVARCHAR(500)  NULL,
		alt         NVARCHAR(300)  NULL,
		color       VARCHAR(7)     NULL,     -- vacío = color de la página
		datos       NVARCHAR(MAX)  NULL,     -- JSON según el tipo (gráfica, frase, Power BI, módulo...)
		en_menu     INT            NOT NULL DEFAULT 0, -- aparece en el menú interno (encabezados de sección)
		menu_texto  NVARCHAR(100)  NULL,
		orden       INT            NOT NULL DEFAULT 0,
		estado      INT            NOT NULL DEFAULT 1,
		creado      DATETIME       NULL,
		editado     DATETIME       NULL
	);
	CREATE INDEX ix_plantilla_bloques ON dbo.plantilla_bloques (pagina_id, orden);
END;
GO
