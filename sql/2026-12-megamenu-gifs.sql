-- A·AS-6 / G12 · Conservar los GIF de lengua de señas del menú anterior.
-- El menú anterior mostraba un GIF al pasar el mouse por: Quiénes somos, Proyectos,
-- PNFH, FNFH, Ley de transparencia y Recaudo. Ley de transparencia ya lo tiene
-- en su categoría; aquí se asignan los otros cinco a las opciones equivalentes.
-- Solo toca opciones de segundo nivel que aún no tengan GIF. Se puede correr varias veces.
UPDATE menu_items SET gif = '/Quienes-Somos.gif', gif_alt = 'Administrador del Fondo en lengua de se&ntilde;as', editado = GETDATE()
WHERE padre_id IS NOT NULL AND url = 'quienes-somos' AND (gif IS NULL OR gif = '');
UPDATE menu_items SET gif = '/FNFH.gif', gif_alt = 'Qui&eacute;nes somos FNFH en lengua de se&ntilde;as', editado = GETDATE()
WHERE padre_id IS NOT NULL AND url = 'fnfh' AND (gif IS NULL OR gif = '');
UPDATE menu_items SET gif = '/Proyectos.gif', gif_alt = 'Proyectos en lengua de se&ntilde;as', editado = GETDATE()
WHERE padre_id IS NOT NULL AND url = 'proyecto' AND (gif IS NULL OR gif = '');
UPDATE menu_items SET gif = '/PNFH.gif', gif_alt = 'PNFH en lengua de se&ntilde;as', editado = GETDATE()
WHERE padre_id IS NOT NULL AND url = 'pnfh' AND (gif IS NULL OR gif = '');
UPDATE menu_items SET gif = '/Recaudo.gif', gif_alt = 'Recaudo en lengua de se&ntilde;as', editado = GETDATE()
WHERE padre_id IS NOT NULL AND url = 'recaudo' AND (gif IS NULL OR gif = '');
GO
