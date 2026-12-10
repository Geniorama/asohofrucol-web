-- ============================================================================
-- A·AS-6 · Megamenú diferenciado ASOHOFRUCOL / FNFH (G01-G05, G11, R01, R05)
-- Motor: SQL Server. Correr una sola vez en el demo y, tras aprobación, en producción:
--   sqlcmd -S localhost -d asohofrucol -E -i sql\2026-12-megamenu.sql
-- Es seguro correrlo de nuevo: solo crea lo que falta y no pisa lo editado en el CMS.
--
-- Los textos se guardan con entidades HTML (&aacute;, &ntilde;...) igual que el
-- resto del CMS, para evitar problemas de codificación con el driver ODBC.
-- ============================================================================

-- 1. Opciones del menú (máximo 2 niveles: padre_id NULL = primer nivel)
IF OBJECT_ID('dbo.menu_items', 'U') IS NULL
BEGIN
	CREATE TABLE dbo.menu_items (
		id             INT IDENTITY(1,1) PRIMARY KEY,
		entidad        VARCHAR(20)    NOT NULL,          -- asohofrucol | fnfh
		padre_id       INT            NULL,              -- NULL = categoría de primer nivel
		titulo         NVARCHAR(200)  NOT NULL,
		url            NVARCHAR(500)  NULL,              -- página (recaudo), ancla (leyes#manual) o URL completa. Vacío = categoría desplegable
		gif            NVARCHAR(300)  NULL,              -- GIF de lengua de señas (solo categorías de primer nivel)
		gif_alt        NVARCHAR(300)  NULL,
		icono          VARCHAR(30)    NULL,              -- inicio = ícono de casa
		nueva_ventana  INT            NOT NULL DEFAULT 0,
		orden          INT            NOT NULL DEFAULT 0,
		estado         INT            NOT NULL DEFAULT 1,
		creado         DATETIME       NULL,
		editado        DATETIME       NULL
	);
	CREATE INDEX ix_menu_items_entidad ON dbo.menu_items (entidad, padre_id, orden);
END;
GO

-- 2. Datos de cada entidad para el encabezado (logos y su vínculo)
IF OBJECT_ID('dbo.menu_entidades', 'U') IS NULL
BEGIN
	CREATE TABLE dbo.menu_entidades (
		id          INT IDENTITY(1,1) PRIMARY KEY,
		clave       VARCHAR(20)    NOT NULL UNIQUE,     -- asohofrucol | fnfh
		nombre      NVARCHAR(100)  NOT NULL,            -- texto del selector "Estás en:"
		logo1       NVARCHAR(300)  NULL,                -- logo de la entidad activa (va primero)
		logo1_alt   NVARCHAR(300)  NULL,
		logo1_url   NVARCHAR(500)  NULL,
		logo2       NVARCHAR(300)  NULL,                -- logo de la otra entidad
		logo2_alt   NVARCHAR(300)  NULL,
		logo2_url   NVARCHAR(500)  NULL,
		orden       INT            NOT NULL DEFAULT 0,
		estado      INT            NOT NULL DEFAULT 1,
		editado     DATETIME       NULL
	);
END;
GO

IF NOT EXISTS (SELECT 1 FROM dbo.menu_entidades WHERE clave = 'fnfh')
	INSERT INTO dbo.menu_entidades (clave, nombre, logo1_alt, logo1_url, logo2_alt, logo2_url, orden, estado)
	VALUES ('fnfh', 'FNFH', 'Fondo Nacional de Fomento Hortifrut&iacute;cola', '/home?entidad=fnfh', 'Asohofrucol', '/home?entidad=asohofrucol', 1, 1);
IF NOT EXISTS (SELECT 1 FROM dbo.menu_entidades WHERE clave = 'asohofrucol')
	INSERT INTO dbo.menu_entidades (clave, nombre, logo1_alt, logo1_url, logo2_alt, logo2_url, orden, estado)
	VALUES ('asohofrucol', 'ASOHOFRUCOL', 'Asohofrucol', '/home?entidad=asohofrucol', 'Fondo Nacional de Fomento Hortifrut&iacute;cola', '/home?entidad=fnfh', 2, 1);
GO

-- 3. Color institucional por entidad (se edita en Admin > Colores)
IF OBJECT_ID('dbo.colores', 'U') IS NOT NULL
BEGIN
	IF NOT EXISTS (SELECT 1 FROM dbo.colores WHERE clave = 'entidad-asohofrucol')
		INSERT INTO dbo.colores (clave, nombre, valor, estado, creado)
		VALUES ('entidad-asohofrucol', N'Color institucional ASOHOFRUCOL: encabezado y menú', '#006C00', 1, GETDATE());
	IF NOT EXISTS (SELECT 1 FROM dbo.colores WHERE clave = 'entidad-fnfh')
		INSERT INTO dbo.colores (clave, nombre, valor, estado, creado)
		VALUES ('entidad-fnfh', N'Color institucional FNFH: encabezado y menú', '#008A00', 1, GETDATE());
END;
GO

-- 4. Estructura aprobada (hoja "1-ASOHOFRUCOL - MegaMenú y Footer", pestaña Estructura).
--    Solo se carga si la tabla está vacía.
IF NOT EXISTS (SELECT 1 FROM dbo.menu_items)
BEGIN
	DECLARE @p INT;
	DECLARE @hoy DATETIME = GETDATE();

	-- ---------------------------------------------------------------- FNFH
	INSERT INTO dbo.menu_items (entidad, padre_id, titulo, url, icono, orden, estado, creado) VALUES ('fnfh', NULL, 'Inicio', 'home', 'inicio', 1, 1, @hoy);

	INSERT INTO dbo.menu_items (entidad, padre_id, titulo, orden, estado, creado) VALUES ('fnfh', NULL, 'Informaci&oacute;n del Fondo', 2, 1, @hoy);
	SET @p = SCOPE_IDENTITY();
	INSERT INTO dbo.menu_items (entidad, padre_id, titulo, url, orden, estado, creado) VALUES
		('fnfh', @p, 'Qui&eacute;nes somos', 'fnfh', 1, 1, @hoy),
		('fnfh', @p, 'Recaudo', 'recaudo', 2, 1, @hoy),
		('fnfh', @p, 'Noticias y eventos', 'noticiasyeventos', 3, 1, @hoy),
		('fnfh', @p, 'Convocatorias', 'noticiasyeventos#convocatorias', 4, 1, @hoy);

	INSERT INTO dbo.menu_items (entidad, padre_id, titulo, orden, estado, creado) VALUES ('fnfh', NULL, 'Programas y proyectos', 3, 1, @hoy);
	SET @p = SCOPE_IDENTITY();
	INSERT INTO dbo.menu_items (entidad, padre_id, titulo, url, orden, estado, creado) VALUES
		('fnfh', @p, 'PNFH', 'pnfh', 1, 1, @hoy),
		('fnfh', @p, 'Proyectos', 'proyecto', 2, 1, @hoy),
		('fnfh', @p, 'Somos Agricultura Tropical', 'somos-agricultura-tropical', 3, 1, @hoy);

	INSERT INTO dbo.menu_items (entidad, padre_id, titulo, orden, estado, creado) VALUES ('fnfh', NULL, 'Comunidad', 4, 1, @hoy);
	SET @p = SCOPE_IDENTITY();
	INSERT INTO dbo.menu_items (entidad, padre_id, titulo, url, orden, estado, creado) VALUES
		('fnfh', @p, 'Mujeres', 'mujeres', 1, 1, @hoy),
		('fnfh', @p, 'Ni&ntilde;os', 'ninos', 2, 1, @hoy),
		('fnfh', @p, 'Coma Sano Viva Sano', 'comasano', 3, 1, @hoy),
		('fnfh', @p, 'Amigos del Fondo', 'lamigos', 4, 1, @hoy);

	INSERT INTO dbo.menu_items (entidad, padre_id, titulo, orden, estado, creado) VALUES ('fnfh', NULL, 'Recursos', 5, 1, @hoy);
	SET @p = SCOPE_IDENTITY();
	INSERT INTO dbo.menu_items (entidad, padre_id, titulo, url, orden, estado, creado) VALUES
		('fnfh', @p, 'Biblioteca', 'biblioteca', 1, 1, @hoy),
		('fnfh', @p, 'Estad&iacute;sticas del sector', 'estadisticas-del-sector', 2, 1, @hoy);

	INSERT INTO dbo.menu_items (entidad, padre_id, titulo, gif, gif_alt, orden, estado, creado) VALUES ('fnfh', NULL, 'Ley de transparencia', '/Ley-de-transparencia.gif', 'Ley de transparencia en lengua de se&ntilde;as', 6, 1, @hoy);
	SET @p = SCOPE_IDENTITY();
	INSERT INTO dbo.menu_items (entidad, padre_id, titulo, url, orden, estado, creado) VALUES
		('fnfh', @p, 'Organigrama FNFH', 'leyes#reporte', 1, 1, @hoy),
		('fnfh', @p, 'Archivos leyes', 'leyes#informacion', 2, 1, @hoy),
		('fnfh', @p, 'Manual de funciones FNFH', 'leyes#manual', 3, 1, @hoy);

	INSERT INTO dbo.menu_items (entidad, padre_id, titulo, orden, estado, creado) VALUES ('fnfh', NULL, 'Atenci&oacute;n al ciudadano', 7, 1, @hoy);
	SET @p = SCOPE_IDENTITY();
	INSERT INTO dbo.menu_items (entidad, padre_id, titulo, url, orden, estado, creado) VALUES
		('fnfh', @p, 'Formulario de contacto', 'contacto#donde', 1, 1, @hoy),
		('fnfh', @p, 'Formulario PQRSD y Felicitaciones', 'contacto#PQRSD', 2, 1, @hoy);

	-- --------------------------------------------------------- ASOHOFRUCOL
	INSERT INTO dbo.menu_items (entidad, padre_id, titulo, url, icono, orden, estado, creado) VALUES ('asohofrucol', NULL, 'Inicio', 'home', 'inicio', 1, 1, @hoy);

	INSERT INTO dbo.menu_items (entidad, padre_id, titulo, orden, estado, creado) VALUES ('asohofrucol', NULL, 'Informaci&oacute;n institucional', 2, 1, @hoy);
	SET @p = SCOPE_IDENTITY();
	INSERT INTO dbo.menu_items (entidad, padre_id, titulo, url, orden, estado, creado) VALUES
		('asohofrucol', @p, 'Administrador del Fondo', 'quienes-somos', 1, 1, @hoy),
		('asohofrucol', @p, 'Noticias y eventos', 'noticiasyeventos', 2, 1, @hoy),
		('asohofrucol', @p, 'Convocatorias', 'noticiasyeventos#convocatorias', 3, 1, @hoy);

	INSERT INTO dbo.menu_items (entidad, padre_id, titulo, orden, estado, creado) VALUES ('asohofrucol', NULL, 'Comunidad', 3, 1, @hoy);
	SET @p = SCOPE_IDENTITY();
	INSERT INTO dbo.menu_items (entidad, padre_id, titulo, url, orden, estado, creado) VALUES
		('asohofrucol', @p, 'Mujeres', 'mujeres', 1, 1, @hoy),
		('asohofrucol', @p, 'Ni&ntilde;os', 'ninos', 2, 1, @hoy),
		('asohofrucol', @p, 'Coma Sano Viva Sano', 'comasano', 3, 1, @hoy),
		('asohofrucol', @p, 'Amigos del Fondo', 'lamigos', 4, 1, @hoy);

	INSERT INTO dbo.menu_items (entidad, padre_id, titulo, orden, estado, creado) VALUES ('asohofrucol', NULL, 'Recursos', 4, 1, @hoy);
	SET @p = SCOPE_IDENTITY();
	INSERT INTO dbo.menu_items (entidad, padre_id, titulo, url, orden, estado, creado) VALUES
		('asohofrucol', @p, 'Biblioteca', 'biblioteca', 1, 1, @hoy),
		('asohofrucol', @p, 'Estad&iacute;sticas del sector', 'estadisticas-del-sector', 2, 1, @hoy);

	INSERT INTO dbo.menu_items (entidad, padre_id, titulo, gif, gif_alt, orden, estado, creado) VALUES ('asohofrucol', NULL, 'Ley de transparencia', '/Ley-de-transparencia.gif', 'Ley de transparencia en lengua de se&ntilde;as', 5, 1, @hoy);
	SET @p = SCOPE_IDENTITY();
	INSERT INTO dbo.menu_items (entidad, padre_id, titulo, url, orden, estado, creado) VALUES
		('asohofrucol', @p, 'Archivos leyes', 'leyes#informacion', 1, 1, @hoy);

	INSERT INTO dbo.menu_items (entidad, padre_id, titulo, orden, estado, creado) VALUES ('asohofrucol', NULL, 'Atenci&oacute;n al ciudadano', 6, 1, @hoy);
	SET @p = SCOPE_IDENTITY();
	INSERT INTO dbo.menu_items (entidad, padre_id, titulo, url, orden, estado, creado) VALUES
		('asohofrucol', @p, 'Formulario de contacto', 'contacto#donde', 1, 1, @hoy),
		('asohofrucol', @p, 'Formulario PQRSD y Felicitaciones', 'contacto#PQRSD', 2, 1, @hoy);
END;
GO
