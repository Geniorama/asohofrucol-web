-- ============================================================================
-- A·AS-17 (AD03) · Color de fondo del encabezado por noticia y por evento
-- Motor: SQL Server. Correr una vez en el demo y, tras aprobación, en producción.
-- Es seguro correrlo de nuevo. NULL o vacío = color por defecto de la sección.
-- ============================================================================

IF COL_LENGTH('dbo.noticias', 'color_encabezado') IS NULL
	ALTER TABLE dbo.noticias ADD color_encabezado VARCHAR(7) NULL;

IF COL_LENGTH('dbo.eventos', 'color_encabezado') IS NULL
	ALTER TABLE dbo.eventos ADD color_encabezado VARCHAR(7) NULL;
