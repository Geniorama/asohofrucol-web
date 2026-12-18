/* ============================================================================
   A·AS-6 · Encabezado y megamenú diferenciado ASOHOFRUCOL / FNFH
   - Escritorio (>= 1200px): desplegables por clic, teclado y paso del cursor.
     Un solo desplegable abierto; se cierra con Esc, clic fuera u otra categoría.
   - Encabezado fijo (ID 06): al bajar quedan fijos el selector de entidad y el
     menú de primer nivel; la franja de logos y las migas se desplazan.
   - Celular / tableta: menú vertical con scroll propio, PSE flotante.
   ============================================================================ */
(function () {
	'use strict';
	var hdr = document.getElementById('fxid');
	if (!hdr || !hdr.classList.contains('as-hdr')) return;

	var mqEsc = window.matchMedia('(min-width: 1200px)');
	var lista = hdr.querySelector('.as-nav__lista');
	var banda = hdr.querySelector('.as-hdr__banda');
	var botones = [].slice.call(hdr.querySelectorAll('.as-nav__boton'));
	var abierto = null;      // botón cuyo desplegable está abierto
	var fijado = false;      // abierto por clic / teclado (no se cierra al salir el cursor)
	var tHover = null;

	function panelDe(btn) { return document.getElementById(btn.getAttribute('aria-controls')); }

	function posicionar(btn, panel) {
		panel.style.left = '0px';
		var lr = lista.getBoundingClientRect();
		var br = btn.getBoundingClientRect();
		var ancho = panel.offsetWidth;
		var margen = 16;
		var margenDer = 64;   // no tapar la barra de accesibilidad (derecha)
		var izq = Math.max(margen, Math.min(br.left, window.innerWidth - margenDer - ancho));
		panel.style.left = (izq - lr.left) + 'px';
	}

	function cerrar(devolverFoco) {
		if (!abierto) return;
		var btn = abierto;
		btn.setAttribute('aria-expanded', 'false');
		var pnl = panelDe(btn);
		pnl.hidden = true;
		var gi = pnl.querySelector('.as-panel__gif');
		if (gi) {
			var gb = gi.getAttribute('data-gif-base') || '';
			if (gb) { gi.setAttribute('src', gb); gi.alt = gi.getAttribute('data-gif-base-alt') || ''; } else gi.hidden = true;
		}
		abierto = null;
		fijado = false;
		if (devolverFoco) btn.focus();
	}

	function abrir(btn, porClic) {
		if (abierto && abierto !== btn) cerrar(false);
		var panel = panelDe(btn);
		btn.setAttribute('aria-expanded', 'true');
		panel.hidden = false;
		posicionar(btn, panel);
		abierto = btn;
		fijado = !!porClic;
	}

	botones.forEach(function (btn) {
		var li = btn.parentNode;
		var panel = panelDe(btn);

		btn.addEventListener('click', function () {
			clearTimeout(tHover);
			if (abierto === btn && fijado) { cerrar(false); return; }
			if (abierto === btn) { fijado = true; return; }   // ya abierto por el cursor: lo deja fijo
			abrir(btn, true);
		});

		btn.addEventListener('keydown', function (e) {
			if (e.key === 'ArrowDown') {
				e.preventDefault();
				abrir(btn, true);
				var primero = panel.querySelector('a');
				if (primero) primero.focus();
			}
		});

		// Navegación con flechas dentro del desplegable
		panel.addEventListener('keydown', function (e) {
			if (e.key !== 'ArrowDown' && e.key !== 'ArrowUp') return;
			var links = [].slice.call(panel.querySelectorAll('a'));
			var i = links.indexOf(document.activeElement);
			if (i < 0) return;
			e.preventDefault();
			var j = e.key === 'ArrowDown' ? Math.min(i + 1, links.length - 1) : i - 1;
			if (j < 0) btn.focus(); else links[j].focus();
		});

		// Paso del cursor (complementario: no es la única forma de abrir)
		li.addEventListener('mouseenter', function () {
			if (!mqEsc.matches) return;
			clearTimeout(tHover);
			if (abierto === btn) return;
			tHover = setTimeout(function () { abrir(btn, false); }, 140);
		});
		li.addEventListener('mouseleave', function () {
			clearTimeout(tHover);
			if (abierto === btn && !fijado) tHover = setTimeout(function () { if (!fijado) cerrar(false); }, 260);
		});

		// Al elegir una opción se cierra (importante en anclas de la misma página)
		panel.addEventListener('click', function (e) {
			if (e.target.closest && e.target.closest('a[href]')) cerrar(false);
		});

		// G12: GIF de lengua de señas por opción (al pasar el mouse o el foco)
		var gifImg = panel.querySelector('.as-panel__gif');
		if (gifImg) {
			var gifBase = gifImg.getAttribute('data-gif-base') || '';
			var gifBaseAlt = gifImg.getAttribute('data-gif-base-alt') || '';
			var mostrarGif = function (src, alt) {
				if (!src) { gifImg.hidden = true; return; }
				if (gifImg.getAttribute('src') !== src) gifImg.setAttribute('src', src);
				gifImg.alt = alt; gifImg.hidden = false;
			};
			var volverGif = function () { mostrarGif(gifBase, gifBaseAlt); };
			[].slice.call(panel.querySelectorAll('.as-panel__link')).forEach(function (a) {
				var g = a.getAttribute('data-gif');
				var entrar = function () { if (g) mostrarGif(g, a.getAttribute('data-gif-alt') || ''); else volverGif(); };
				a.addEventListener('mouseenter', entrar);
				a.addEventListener('focus', entrar);
			});
			panel.addEventListener('mouseleave', volverGif);
		}

		// Al salir con Tab del bloque, se cierra
		li.addEventListener('focusout', function (e) {
			if (abierto === btn && e.relatedTarget && !li.contains(e.relatedTarget)) cerrar(false);
		});
	});

	document.addEventListener('keydown', function (e) {
		if (e.key !== 'Escape' && e.key !== 'Esc') return;
		if (abierto) { cerrar(true); return; }
		if (btnMenu && btnMenu.getAttribute('aria-expanded') === 'true') { cerrarMovil(true); }
	});

	document.addEventListener('click', function (e) {
		if (abierto && !abierto.parentNode.contains(e.target)) cerrar(false);
	});

	window.addEventListener('resize', function () {
		if (abierto) posicionar(abierto, panelDe(abierto));
	});

	// -------------------------------------------------- encabezado fijo (ID 06)
	var raf = null;
	function alDesplazar() {
		raf = null;
		if (!mqEsc.matches) {
			hdr.classList.remove('as-hdr--fijo', 'as-hdr--fijo-nav');
			// Celular (ajuste Ekon 7 menú 7): línea blanca bajo el encabezado fijo al bajar,
			// para que no se funda con el footer (mismo color de fondo).
			hdr.classList.toggle('as-hdr--desplazado', (window.pageYOffset || document.documentElement.scrollTop) > 0);
			return;
		}
		hdr.classList.remove('as-hdr--desplazado');
		// Distancia recorrida desde el inicio del encabezado: el selector queda fijo
		// apenas empieza a salir y el menú justo cuando la franja de logos termina de pasar.
		var recorrido = -hdr.getBoundingClientRect().top;
		hdr.classList.toggle('as-hdr--fijo', recorrido > 0);
		hdr.classList.toggle('as-hdr--fijo-nav', recorrido >= banda.offsetHeight);
	}
	window.addEventListener('scroll', function () { if (!raf) raf = requestAnimationFrame(alDesplazar); }, { passive: true });

	// ------------------------------------------------------------- celular
	var btnMenu = document.getElementById('as-abrir-menu');
	var movil = document.getElementById('as-menu-movil');

	function abrirMovil() {
		hdr.classList.add('as-hdr--menu-abierto');
		document.body.classList.add('as-menu-abierto');
		btnMenu.setAttribute('aria-expanded', 'true');
		var alto = banda.getBoundingClientRect().bottom;
		movil.style.setProperty('--as-movil-top', Math.round(alto) + 'px');
		movil.hidden = false;
		movil.scrollTop = 0;
	}
	function cerrarMovil(devolverFoco) {
		hdr.classList.remove('as-hdr--menu-abierto');
		document.body.classList.remove('as-menu-abierto');
		btnMenu.setAttribute('aria-expanded', 'false');
		movil.hidden = true;
		if (devolverFoco) btnMenu.focus();
	}
	if (btnMenu && movil) {
		btnMenu.addEventListener('click', function () {
			if (btnMenu.getAttribute('aria-expanded') === 'true') cerrarMovil(false); else abrirMovil();
		});
		[].slice.call(movil.querySelectorAll('.as-movil__cat[aria-controls]')).forEach(function (cat) {
			cat.addEventListener('click', function () {
				var abrirEste = cat.getAttribute('aria-expanded') !== 'true';
				[].slice.call(movil.querySelectorAll('.as-movil__cat[aria-expanded="true"]')).forEach(function (o) {
					o.setAttribute('aria-expanded', 'false');
					document.getElementById(o.getAttribute('aria-controls')).hidden = true;
				});
				if (abrirEste) {
					cat.setAttribute('aria-expanded', 'true');
					document.getElementById(cat.getAttribute('aria-controls')).hidden = false;
				}
			});
		});
		// Un ancla dentro de la misma página cierra el menú para mostrar la sección
		movil.addEventListener('click', function (e) {
			var a = e.target.closest ? e.target.closest('a[href]') : null;
			if (a && a.hash && a.pathname === location.pathname) cerrarMovil(false);
		});
	}

	// --------------------------------------- buscador: un solo componente que se mueve
	var buscador = document.getElementById('as-buscador');
	var slotEsc = document.getElementById('as-slot-buscador-escritorio');
	var slotMovil = document.getElementById('as-slot-buscador-movil');
	function ubicarBuscador() {
		if (!buscador || !slotEsc || !slotMovil) return;
		var destino = mqEsc.matches ? slotEsc : slotMovil;
		if (buscador.parentNode !== destino) destino.appendChild(buscador);
	}
	function placeholder() {
		var inp = buscador && buscador.querySelector('input.gsc-input');
		if (inp && !inp.getAttribute('data-as')) {
			inp.setAttribute('placeholder', 'Buscar...');
			inp.setAttribute('data-as', '1');
			if (!inp.getAttribute('aria-label')) inp.setAttribute('aria-label', 'Buscar en el sitio');
			return true;
		}
		return !!inp;
	}
	if (buscador && 'MutationObserver' in window) {
		// CSE dibuja el campo después de cargar: se ajusta el texto de ayuda al aparecer
		var mo = new MutationObserver(function () { if (placeholder()) mo.disconnect(); });
		mo.observe(buscador, { childList: true, subtree: true });
	}

	function alCambiarTamano() {
		ubicarBuscador();
		if (mqEsc.matches) { if (btnMenu && btnMenu.getAttribute('aria-expanded') === 'true') cerrarMovil(false); }
		else cerrar(false);
		alDesplazar();
	}
	if (mqEsc.addEventListener) mqEsc.addEventListener('change', alCambiarTamano); else if (mqEsc.addListener) mqEsc.addListener(alCambiarTamano);
	ubicarBuscador();
	alDesplazar();

	// Selector FNFH / ASOHOFRUCOL (ajuste Ekon 7 menú 6): las pestañas son enlaces que
	// recargan la página y el foco volvía al inicio del documento. Si se activaron con
	// teclado (Enter: click con detail 0), al cargar la nueva página el foco queda en la
	// pestaña activa para seguir con Tab sin usar el mouse.
	var CLAVE_FOCO = 'as-foco-selector';
	[].slice.call(hdr.querySelectorAll('.as-selector__link')).forEach(function (a) {
		function marcar() { try { sessionStorage.setItem(CLAVE_FOCO, '1'); } catch (err) {} }
		a.addEventListener('keydown', function (e) {
			if (e.key === 'Enter' || e.key === ' ') marcar();
		});
		a.addEventListener('click', function (e) {
			if (e.detail === 0) marcar();
		});
	});
	(function () {
		var pedir = null;
		try { pedir = sessionStorage.getItem(CLAVE_FOCO); sessionStorage.removeItem(CLAVE_FOCO); } catch (err) {}
		if (!pedir) return;
		function enfocar() {
			var activa = hdr.querySelector('.as-selector__item.is-activa .as-selector__link');
			if (!activa) return;
			try { activa.focus({ preventScroll: true }); } catch (err) { activa.focus(); }
		}
		enfocar();
		window.addEventListener('load', enfocar);
		setTimeout(enfocar, 60);
	})();

	// Ancla al entrar desde otra página: las imágenes cargan después del salto y la
	// sección queda corrida; al terminar de cargar se vuelve a ubicar (respeta el encabezado fijo).
	window.addEventListener('load', function () {
		if (!location.hash || location.hash.length < 2) return;
		var destino = null;
		try { destino = document.getElementById(decodeURIComponent(location.hash.slice(1))); } catch (err) { destino = null; }
		if (destino && destino.scrollIntoView) setTimeout(function () { destino.scrollIntoView({ block: 'start' }); }, 50);
	});
})();

/* G07 (QA Diego): botón "compartir" de noticias y eventos. Usa el menú nativo del dispositivo
   o, si no existe, copia el enlace y lo anuncia. */
(function () {
	document.addEventListener('click', function (e) {
		var a = e.target.closest ? e.target.closest('a.as-compartir') : null;
		if (!a) return;
		e.preventDefault();
		var url = a.href, titulo = a.getAttribute('data-titulo') || document.title;
		var avisar = function (txt) {
			var v = document.getElementById('as-compartir-aviso');
			if (!v) {
				v = document.createElement('div');
				v.id = 'as-compartir-aviso';
				v.className = 'as-compartir-aviso';
				v.setAttribute('role', 'status');
				document.body.appendChild(v);
			}
			v.textContent = txt;
			v.classList.add('is-visible');
			clearTimeout(v._t);
			v._t = setTimeout(function () { v.classList.remove('is-visible'); }, 2500);
		};
		if (navigator.share) {
			navigator.share({ title: titulo, url: url }).catch(function () {});
		} else if (navigator.clipboard && window.isSecureContext) {
			navigator.clipboard.writeText(url).then(function () { avisar('Enlace copiado'); }, function () { window.prompt('Copie el enlace:', url); });
		} else {
			window.prompt('Copie el enlace:', url);
		}
	});
})();
