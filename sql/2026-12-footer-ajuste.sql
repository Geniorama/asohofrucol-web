-- Ajuste QA footer (10 dic 2026): los logos de campaña no llevan filtro blanco
-- (el de "Coma sano 7x7" tiene texto verde y se volvía una mancha) y se corrige "Contácto".
UPDATE footer_items SET icono = NULL, editado = GETDATE()
	WHERE seccion = 'logos' AND icono = 'blanco' AND imagen IN ('/assets/img/logoF3.png', '/assets/img/logoF4.png');
UPDATE footer_datos SET valor = 'Contacto', editado = GETDATE()
	WHERE clave = 'titulo_contacto' AND valor = 'Cont&aacute;cto';
