-- A·AS-8 · G14 · Retira las 3 páginas migradas a la plantilla (16 dic 2026).
-- Ekon 7 aclaró que Proyectos, PNFH y Somos Agricultura Tropical conservan su
-- diseño original; la plantilla es solo para proyectos nuevos o temporales.
-- Borra por slug (en el demo eran los ids 3, 4 y 5). Las imágenes subidas en
-- img\plantilla no se tocan.
BEGIN TRANSACTION;
DELETE b FROM dbo.plantilla_bloques b
	INNER JOIN dbo.plantilla_paginas p ON p.id = b.pagina_id
	WHERE p.slug IN ('proyectos', 'pnfh', 'somos-agricultura-tropical');
DELETE FROM dbo.plantilla_paginas
	WHERE slug IN ('proyectos', 'pnfh', 'somos-agricultura-tropical');
COMMIT TRANSACTION;
