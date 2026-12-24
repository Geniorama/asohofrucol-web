// Visor de los bloques PDF de Convocatorias (.as-blq__pdf[data-pdf]).
// Escritorio: visor nativo del navegador (<object>).
// Celular o navegador sin visor nativo: PDF.js, que dibuja cada página en un canvas.
(function () {
	var PDFJS = '/assets/js/pdfjs/pdf.min.js?v=3.11.174';
	var WORKER = '/assets/js/pdfjs/pdf.worker.min.js?v=3.11.174';
	var cajas = document.querySelectorAll('.as-blq__pdf[data-pdf]');
	if (!cajas.length) return;

	var ua = navigator.userAgent;
	var movil = /Android|iPhone|iPad|iPod|Mobile/i.test(ua)
		|| (/Macintosh/.test(ua) && navigator.maxTouchPoints > 1) // iPad con sitio de escritorio
		|| window.matchMedia('(max-width: 767px)').matches;
	var usarPdfjs = movil || navigator.pdfViewerEnabled === false;

	// El mismo sitio con y sin www es otro origen para el navegador: se usa la ruta local.
	function urlLocal(u) {
		var a = new URL(u, location.href);
		var limpio = function (h) { return h.replace(/^www\./i, '').toLowerCase(); };
		return limpio(a.host) === limpio(location.host) ? location.origin + a.pathname + a.search : a.href;
	}

	function aviso(caja, texto, conBoton) {
		caja.textContent = '';
		var p = document.createElement('p');
		p.className = 'as-blq__pdf-alt';
		p.setAttribute('role', 'status');
		p.textContent = texto;
		caja.appendChild(p);
		if (conBoton) {
			var a = document.createElement('a');
			a.className = 'as-blq__btn as-blq__pdf-abrir';
			a.href = caja.getAttribute('data-pdf');
			a.target = '_blank';
			a.rel = 'noopener';
			a.textContent = 'Abrir el PDF';
			caja.appendChild(a);
		}
	}

	function nativo(caja) {
		var o = document.createElement('object');
		o.type = 'application/pdf';
		o.data = caja.getAttribute('data-pdf') + '#view=FitH';
		o.setAttribute('aria-label', caja.getAttribute('data-nombre'));
		var p = document.createElement('p');
		p.className = 'as-blq__pdf-alt';
		p.textContent = 'Su navegador no puede mostrar el documento aquí.';
		o.appendChild(p);
		caja.textContent = '';
		caja.appendChild(o);
	}

	var libreria;
	function cargarPdfjs() {
		return libreria || (libreria = new Promise(function (ok, mal) {
			var s = document.createElement('script');
			s.src = PDFJS;
			s.onload = function () {
				window.pdfjsLib.GlobalWorkerOptions.workerSrc = WORKER;
				ok(window.pdfjsLib);
			};
			s.onerror = mal;
			document.head.appendChild(s);
		}));
	}

	function conPdfjs(caja) {
		aviso(caja, 'Cargando documento…');
		cargarPdfjs().then(function (lib) {
			// isEvalSupported: false evita ejecutar código incluido en fuentes de un PDF (CVE-2024-4367)
			return lib.getDocument({ url: urlLocal(caja.getAttribute('data-pdf')), isEvalSupported: false }).promise;
		}).then(function (doc) {
			return doc.getPage(1).then(function (primera) { pintar(caja, doc, primera); });
		}).catch(function (err) {
			if (window.console) console.warn('Visor PDF:', err);
			aviso(caja, 'No fue posible mostrar el documento aquí.', true);
		});
	}

	function pintar(caja, doc, primera) {
		var lista = document.createElement('div');
		lista.className = 'as-blq__pdf-paginas';
		lista.tabIndex = 0;
		lista.setAttribute('role', 'region');
		lista.setAttribute('aria-label', caja.getAttribute('data-nombre') + ' (desplazable)');
		caja.textContent = '';
		caja.appendChild(lista);
		var base = primera.getViewport({ scale: 1 });

		function dibujar(hoja) {
			if (hoja.tarea) return;
			var tarea = hoja.tarea = {};
			doc.getPage(hoja.numero).then(function (pag) {
				if (hoja.tarea !== tarea) return;
				var v1 = pag.getViewport({ scale: 1 });
				hoja.el.style.aspectRatio = v1.width + ' / ' + v1.height;
				// Más resolución que la pantalla para que el texto siga nítido al ampliar con los dedos
				var nitidez = Math.min((window.devicePixelRatio || 1) * 1.5, 3);
				var vista = pag.getViewport({ scale: hoja.el.clientWidth * nitidez / v1.width });
				var c = document.createElement('canvas');
				c.width = Math.floor(vista.width);
				c.height = Math.floor(vista.height);
				c.setAttribute('role', 'img');
				c.setAttribute('aria-label', 'Página ' + hoja.numero + ' de ' + doc.numPages);
				tarea.render = pag.render({ canvasContext: c.getContext('2d'), viewport: vista });
				return tarea.render.promise.then(function () {
					if (hoja.tarea !== tarea) return;
					hoja.el.textContent = '';
					hoja.el.appendChild(c);
				});
			}).catch(function (err) {
				if (err && err.name === 'RenderingCancelledException') return;
				if (window.console) console.warn('Visor PDF, página ' + hoja.numero + ':', err);
			});
		}

		// Las páginas lejanas se borran para no agotar la memoria del celular
		function soltar(hoja) {
			if (!hoja.tarea) return;
			if (hoja.tarea.render) hoja.tarea.render.cancel();
			hoja.tarea = null;
			hoja.el.textContent = '';
		}

		var hojas = [];
		var obs = new IntersectionObserver(function (entradas) {
			entradas.forEach(function (en) {
				var hoja = hojas[en.target.getAttribute('data-pagina') - 1];
				if (en.isIntersecting) dibujar(hoja); else soltar(hoja);
			});
		}, { root: lista, rootMargin: '600px 0px' });

		for (var n = 1; n <= doc.numPages; n++) {
			var el = document.createElement('div');
			el.className = 'as-blq__pdf-pagina';
			el.setAttribute('data-pagina', n);
			el.style.aspectRatio = base.width + ' / ' + base.height;
			lista.appendChild(el);
			hojas.push({ numero: n, el: el, tarea: null });
			obs.observe(el);
		}
	}

	Array.prototype.forEach.call(cajas, usarPdfjs ? conPdfjs : nativo);
})();
