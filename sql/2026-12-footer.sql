-- ============================================================================
-- A·AS-7 · Footer administrable ASOHOFRUCOL / FNFH (G09, G10)
-- Motor: SQL Server. Correr en el demo y, tras aprobación, en producción:
--   sqlcmd -S localhost -d asohofrucol -E -i sql\2026-12-footer.sql
-- Es seguro correrlo de nuevo: solo crea lo que falta y no pisa lo editado en el CMS.
-- Textos con entidades HTML (&aacute;, &ntilde;...) como el resto del CMS.
-- ============================================================================

-- 1. Enlaces y elementos del footer
IF OBJECT_ID('dbo.footer_items', 'U') IS NULL
BEGIN
	CREATE TABLE dbo.footer_items (
		id             INT IDENTITY(1,1) PRIMARY KEY,
		entidad        VARCHAR(20)    NOT NULL DEFAULT 'todas', -- todas | asohofrucol | fnfh
		seccion        VARCHAR(20)    NOT NULL,   -- info | transparencia | redes | plataformas | logos | legal
		titulo         NVARCHAR(200)  NOT NULL,   -- texto visible (en logos: texto alternativo)
		url            NVARCHAR(500)  NULL,
		icono          VARCHAR(30)    NULL,       -- redes: facebook | instagram | youtube | x | tiktok | whatsapp. logos: blanco
		imagen         NVARCHAR(300)  NULL,       -- logos y redes con ícono propio
		nueva_ventana  INT            NOT NULL DEFAULT 0,
		orden          INT            NOT NULL DEFAULT 0,
		estado         INT            NOT NULL DEFAULT 1,
		creado         DATETIME       NULL,
		editado        DATETIME       NULL
	);
	CREATE INDEX ix_footer_items_seccion ON dbo.footer_items (seccion, entidad, orden);
END;
GO

-- 2. Datos de contacto y textos
IF OBJECT_ID('dbo.footer_datos', 'U') IS NULL
BEGIN
	CREATE TABLE dbo.footer_datos (
		clave    VARCHAR(50)     NOT NULL PRIMARY KEY,
		valor    NVARCHAR(1000)  NULL,
		editado  DATETIME        NULL
	);
END;
GO

DECLARE @d TABLE (clave VARCHAR(50), valor NVARCHAR(1000));
INSERT INTO @d (clave, valor) VALUES
	('titulo_info', 'Informaci&oacute;n Institucional'),
	('titulo_transparencia', 'Transparencia y Atenci&oacute;n al ciudadano'),
	('titulo_contacto', 'Cont&aacute;cto'),
	('titulo_redes', 'S&iacute;ganos en'),
	('titulo_plataformas', 'Plataformas:'),
	('correo', 'contactenos@asohofrucol.com.co'),
	('telefono', 'Conmutador: (+57) 601 745 62 28'),
	('horario_titulo', 'Horario de Atenci&oacute;n:'),
	('horario', 'Lunes a Viernes 8:00 am a 12:30 pm' + CHAR(10) + 'y de 1:30 pm a 4:00 pm'),
	('direccion', 'Cra 10 No. 19-45 Piso 9 Bogot&aacute;, Colombia'),
	('notificaciones_titulo', 'Notificaciones Judiciales:'),
	('notificaciones_correo', 'presidencia@asohofrucol.com.co'),
	('copyright', '&copy; 2020 ASOHOFRUCOL, Todos los derechos reservados'),
	('creditos_texto', 'Dise&ntilde;o y programaci&oacute;n Ekon7.com'),
	('creditos_url', 'http://www.ekon7.com/');
INSERT INTO dbo.footer_datos (clave, valor, editado)
	SELECT d.clave, d.valor, GETDATE() FROM @d d
	WHERE NOT EXISTS (SELECT 1 FROM dbo.footer_datos f WHERE f.clave = d.clave);
GO

-- 3. Carga inicial (solo si la tabla está vacía). Ekon 7 hace la carga definitiva desde el CMS.
IF NOT EXISTS (SELECT 1 FROM dbo.footer_items)
BEGIN
	DECLARE @hoy DATETIME = GETDATE();
	DECLARE @e TABLE (k VARCHAR(20));
	INSERT INTO @e VALUES ('fnfh'), ('asohofrucol');

	-- Información institucional y Transparencia: independientes por entidad
	INSERT INTO dbo.footer_items (entidad, seccion, titulo, url, nueva_ventana, orden, estado, creado)
	SELECT e.k, v.seccion, v.titulo, v.url, v.nv, v.orden, 1, @hoy FROM @e e CROSS JOIN (VALUES
		('info', 'Trabaje con Nosotros', 'https://sigpropre.asohofrucol.com.co/login', 1, 1),
		('info', 'Convocatorias', 'noticiasyeventos#convocatorias', 0, 2),
		('info', 'Certificados', 'http://sigeca.asohofrucol.com.co:9020/Certificados/GenerarCertificados.aspx', 1, 3),
		('info', 'Contabilidad', 'contabilidad', 0, 4),
		('transparencia', 'Ley de Transparencia', 'leyes', 0, 1),
		('transparencia', 'Cont&aacute;ctenos', 'contacto#donde', 0, 2),
		('transparencia', 'PQRSD y Felicitaciones', 'contacto#PQRSD', 0, 3)
	) v (seccion, titulo, url, nv, orden);

	-- Comunes a ambas entidades
	INSERT INTO dbo.footer_items (entidad, seccion, titulo, url, icono, imagen, nueva_ventana, orden, estado, creado) VALUES
		('todas', 'redes', 'facebook.com/Asohofrucol/', 'https://www.facebook.com/Asohofrucol/', 'facebook', NULL, 1, 1, 1, @hoy),
		('todas', 'redes', '@Asohofrucol', 'https://www.instagram.com/asohofrucol/', 'instagram', NULL, 1, 2, 1, @hoy),
		('todas', 'redes', '@AsohofrucolFNFH', 'https://www.youtube.com/@asohofrucolfnfh', 'youtube', NULL, 1, 3, 1, @hoy),
		('todas', 'redes', '@Asohofrucol', 'https://twitter.com/asohofrucol', 'x', NULL, 1, 4, 1, @hoy),
		('todas', 'redes', '@asohofrucol', 'https://www.tiktok.com/@asohofrucol', 'tiktok', NULL, 1, 5, 1, @hoy),
		('todas', 'redes', 'FNFH / Asohofrucol', 'https://whatsapp.com/channel/0029Vb2Y3Zq90x2wfYC7YQ1L', 'whatsapp', NULL, 1, 6, 1, @hoy),
		('todas', 'plataformas', 'SIG', 'https://asohofrucol2.sharepoint.com/sites/SIG', NULL, NULL, 1, 1, 1, @hoy),
		('todas', 'plataformas', 'SEVENET', 'http://sevenet.asohofrucol.com.co:81/docusevenet/inicio/index.php', NULL, NULL, 1, 2, 1, @hoy),
		('todas', 'plataformas', 'SIGECA 2024', 'http://sigeca.asohofrucol.com.co:9091/', NULL, NULL, 1, 3, 1, @hoy),
		('todas', 'plataformas', 'SIGPRO', 'https://sigpropre.asohofrucol.com.co/login', NULL, NULL, 1, 4, 1, @hoy),
		('todas', 'plataformas', 'RECAUDONET', 'https://recaudonet.asohofrucol.com.co', NULL, NULL, 1, 5, 1, @hoy),
		('todas', 'plataformas', 'RECAUDADORES WEB', 'https://recaudonet.asohofrucol.com.co:8181/Account/Logon.aspx', NULL, NULL, 1, 6, 1, @hoy),
		('todas', 'logos', 'Coma sano, viva sano 7x7', 'comasano', 'blanco', '/assets/img/logoF3.png', 0, 1, 1, @hoy),
		('todas', 'logos', 'Los Amigos', 'lamigos', 'blanco', '/assets/img/logoF4.png', 0, 2, 1, @hoy),
		('todas', 'legal', 'Mapa del sitio', 'mapadelsitio', NULL, NULL, 0, 1, 1, @hoy),
		('todas', 'legal', 'Pol&iacute;tica de protecci&oacute;n de datos', '/img/configuracionesFiles/8POL&Iacute;TICA_DE_PROTECCI&Oacute;N_DE_DATOS.pdf', NULL, NULL, 1, 2, 1, @hoy),
		('todas', 'legal', 'T&eacute;rminos de uso del sitio web', '/img/configuracionesFiles/9T&Eacute;RMINOS DE USO DEL SITIO WEB.pdf', NULL, NULL, 1, 3, 1, @hoy),
		('todas', 'legal', 'Condiciones de uso', '/Politicas', NULL, NULL, 1, 4, 1, @hoy),
		('todas', 'legal', 'Pol&iacute;tica manejo de informaci&oacute;n confidencial', '/img/archivosGeneralesFiles/3288POLITICA MANEJO DE INFORMACION CONFIDENCIAL.pdf', NULL, NULL, 1, 5, 1, @hoy),
		-- Cookies: oculto hasta que exista su página (el footer anterior enlazaba a "#")
		('todas', 'legal', 'Cookies', '', NULL, NULL, 0, 6, 0, @hoy);
END;
GO
