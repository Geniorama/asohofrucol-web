-- ============================================================================
-- A·AS-13 · AD01 · Memorias de eventos (Biblioteca). Absorbe R23 y R24.
-- Motor: SQL Server. Correr en el demo y, tras aprobación, en producción:
--   sqlcmd -S localhost -d asohofrucol -E -i sql\2026-12-memorias-eventos.sql
-- Es seguro correrlo de nuevo: solo crea lo que falta y no pisa lo editado en el CMS.
-- ============================================================================

-- 1. Eventos con memorias
--    conferencias: JSON {"v":2,"enlace":"https://...","dias":[{"nombre":"Día 1","conferencias":
--      [{"titulo":"...","conferencistas":"HTML mínimo"}],"videos":"un enlace por línea"}]}
--      Formato anterior, aún válido: [{"titulo":"...","conferencistas":"texto"}] con videos en video_url.
--    orden: menor = primero dentro del mismo año. estado: 1 visible, 0 oculto.
IF OBJECT_ID('dbo.memorias_eventos', 'U') IS NULL
BEGIN
	CREATE TABLE dbo.memorias_eventos (
		id            INT IDENTITY(1,1) PRIMARY KEY,
		anio          INT            NULL,
		titulo        NVARCHAR(300)  NOT NULL,
		pdf_url       NVARCHAR(500)  NULL,
		conferencias  NVARCHAR(MAX)  NULL,
		video_url     NVARCHAR(500)  NULL,
		orden         INT            NOT NULL DEFAULT 0,
		estado        INT            NOT NULL DEFAULT 1,
		creado        DATETIME       NULL,
		editado       DATETIME       NULL
	);
	CREATE INDEX ix_memorias_eventos ON dbo.memorias_eventos (estado, orden);
END;
GO
